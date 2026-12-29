<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentStoreRequest;
use App\Http\Requests\PaymentUpdateRequest;
use App\Models\ApplicationRequest;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $query = Payment::with('applicationRequest.documentType')->latest('id');

        if (! $user->isAdmin()) {
            $query->whereHas('applicationRequest', fn ($q) => $q->where('user_id', $user->id));
        }

        return view('payments.index', [
            'payments' => $query->get(),
        ]);
    }

    public function create(Request $request): View
    {
        $user = $request->user();

        $applicationRequests = ApplicationRequest::with('documentType')
            ->when(! $user->isAdmin(), fn ($query) => $query->where('user_id', $user->id))
            ->doesntHave('payment')
            ->latest('id')
            ->get();

        $applicationRequest = null;
        if ($request->filled('application_request_id')) {
            $applicationRequest = ApplicationRequest::with('documentType')
                ->findOrFail((int) $request->query('application_request_id'));
            $this->authorize('create', [Payment::class, $applicationRequest]);
        } else {
            $applicationRequest = $applicationRequests->first();
        }

        return view('payments.create', [
            'applicationRequest' => $applicationRequest,
            'applicationRequests' => $applicationRequests,
        ]);
    }

    public function store(PaymentStoreRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $appRequest = ApplicationRequest::with(['documentType', 'appointment', 'payment'])
            ->findOrFail($validated['application_request_id']);

        $this->authorize('create', [Payment::class, $appRequest]);

        if ($appRequest->payment && $appRequest->payment->status === 'paid') {
            return redirect()
                ->route('application-requests.show', $appRequest)
                ->with('warning', 'Taksa za ovaj zahtev je već plaćena.');
        }

        if ($validated['method'] === 'card') {
            $cardNumber = preg_replace('/\D+/', '', (string) ($validated['card_number'] ?? ''));
            $cardCvv = (string) ($validated['card_cvv'] ?? '');

            if (($cardNumber !== '' && str_ends_with($cardNumber, '0000')) || $cardCvv === '000') {
                return back()
                    ->withInput()
                    ->with('payment_error', 'Transakcija nije odobrena od strane platnog procesora.');
            }
        }

        $authoritativeAmount = (float) $appRequest->fee_amount > 0
            ? $appRequest->fee_amount
            : (optional($appRequest->documentType)->fee ?? 0);

        $isCard = $validated['method'] === 'card';

        $payment = Payment::create([
            'application_request_id' => $appRequest->id,
            'reference_number' => ($validated['reference_number'] ?? null)
                ?: ('97-'.now()->format('ymd').'-'.strtoupper(Str::random(5))),
            'amount' => $authoritativeAmount,
            'method' => $validated['method'],
            'status' => $isCard ? 'paid' : 'pending',
            'provider_reference' => $isCard ? ('PAY-'.strtoupper(Str::random(10))) : null,
            'paid_at' => $isCard ? now() : null,
        ]);

        if ($isCard) {
            $appRequest->update(['status' => 'paid']);

            if (! $appRequest->appointment) {
                return redirect()
                    ->route('appointments.create', ['application_request_id' => $appRequest->id])
                    ->with('success', 'Uplata takse je uspešno evidentirana (Plaćena). Sada izaberite policijsku stanicu i slobodan termin.');
            }

            return redirect()
                ->route('application-requests.show', $payment->application_request_id)
                ->with('success', 'Uspešno podnet zahtev! Taksa je uspešno plaćena.');
        }

        return redirect()
            ->route('application-requests.show', $payment->application_request_id)
            ->with('status', 'Uplatnica je evidentirana. Status takse će biti ažuriran na „Plaćena“ nakon knjiženja uplate.');
    }

    public function show(Request $request, Payment $payment): View
    {
        $payment->load('applicationRequest.documentType');
        $this->authorize('view', $payment);

        return view('payments.show', [
            'payment' => $payment,
        ]);
    }

    public function edit(Request $request, Payment $payment): View
    {
        $payment->load('applicationRequest.documentType');
        $this->authorize('update', $payment);

        return view('payments.edit', [
            'payment' => $payment,
        ]);
    }

    public function update(PaymentUpdateRequest $request, Payment $payment): RedirectResponse
    {
        $payment->load('applicationRequest');
        $this->authorize('update', $payment);

        $validated = $request->validated();

        $payment->update([
            'method' => $validated['method'],
            'status' => $validated['status'],
            'provider_reference' => $validated['provider_reference'] ?? $payment->provider_reference,
            'paid_at' => $validated['status'] === 'paid' && ! $payment->paid_at
                ? now()
                : ($validated['paid_at'] ?? $payment->paid_at),
        ]);

        if ($validated['status'] === 'paid') {
            ApplicationRequest::query()
                ->whereKey($payment->application_request_id)
                ->update(['status' => 'paid']);
        }

        return redirect()
            ->route('payments.show', $payment)
            ->with('success', 'Podaci o uplati su uspešno ažurirani.');
    }

    public function destroy(Request $request, Payment $payment): RedirectResponse
    {
        $payment->load('applicationRequest');
        $this->authorize('delete', $payment);

        $payment->delete();

        return redirect()
            ->route('payments.index')
            ->with('status', 'Zapis o uplati je obrisan.');
    }
}
