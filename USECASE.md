# UC01: Podnošenje zahteva za izdavanje pasoša

**Akter:** Građanin (Dejan Žarković)

**Sekundarni akteri:** MUP aplikacija, Email servis, SMS servis, Baza podataka MUP-a, Sistem za elektronsko plaćanje.

**Okidač:** Građanin otvara MUP aplikaciju i bira opciju „Registracija“.

**Preduslov:**
- Građanin ima pristup internetu.
- Građanin poseduje mobilni telefon i aktivnu email adresu.
- Građanin nema aktivan korisnički nalog u MUP aplikaciji.
- Građanin poseduje važeće lične podatke potrebne za registraciju.

**Postuslov:** Građanin je uspešno podneo zahtev za izdavanje pasoša, izvršio uplatu takse i dobio potvrdu o podnetom zahtevu, kao i informacije o zakazanom terminu i potrebnoj dokumentaciji.

**Ulaz:**
- Ime i prezime.
- JMBG.
- Email adresa.
- Lozinka.
- Jednokratni PIN dobijen putem SMS poruke.
- Podaci potrebni za podnošenje zahteva.
- Podaci za zakazivanje termina.
- Podaci za plaćanje.

**Izlaz:**
- Aktiviran korisnički nalog.
- Potvrda uspešne prijave.
- Evidentiran zahtev za izdavanje pasoša.
- Potvrda o izvršenoj uplati.
- Zakazan termin za dolazak u policijsku stanicu.
- Lista potrebne dokumentacije.

## Glavni tok

1. Građanin otvara MUP aplikaciju.
2. Aplikacija prikazuje početni ekran sa opcijama „Prijava“ i „Registracija“.
3. Građanin bira opciju „Registracija“.
4. Aplikacija prikazuje formular za registraciju korisničkog naloga.
5. Građanin unosi ime, prezime, JMBG, email adresu i lozinku.
6. Građanin potvrđuje unete podatke.
7. Aplikacija proverava ispravnost unetih podataka.
8. Aplikacija šalje email poruku sa linkom za potvrdu registracije.
9. Građanin otvara svoju email aplikaciju i pronalazi pristiglu poruku.
10. Građanin klikće na link za potvrdu registracije.
11. Aplikacija potvrđuje uspešnu aktivaciju korisničkog naloga.
12. Građanin se vraća u MUP aplikaciju i bira opciju „Prijava“.
13. Aplikacija prikazuje formular za prijavljivanje.
14. Građanin unosi email adresu i lozinku.
15. Aplikacija proverava ispravnost kredencijala.
16. Aplikacija šalje jednokratni PIN putem SMS poruke na registrovani broj telefona.
17. Građanin unosi dobijeni PIN.
18. Aplikacija proverava ispravnost PIN-a.
19. Aplikacija potvrđuje uspešnu prijavu i prikazuje početnu stranicu korisničkog naloga.
20. Građanin bira opciju „+ Novi zahtev“.
21. Aplikacija prikazuje dostupne vrste zahteva za izdavanje ličnih dokumenata.
22. Građanin bira kategoriju „Pasoš“.
23. Aplikacija prikazuje potrebne korake za podnošenje zahteva.
24. Građanin proverava prikazane lične podatke.
25. Aplikacija proverava unete podatke sa bazom podataka MUP-a.
26. Aplikacija potvrđuje ispravnost podataka.
27. Građanin potvrđuje podatke i prelazi na zakazivanje termina.
28. Aplikacija prikazuje dostupne policijske stanice i slobodne termine.
29. Građanin bira najbližu policijsku stanicu i odgovarajući slobodan termin.
30. Aplikacija evidentira izabrani termin.
31. Aplikacija prikazuje potvrdu o zakazanom terminu, listu potrebnih dokumenata i iznos takse.
32. Građanin prelazi na opciju za plaćanje.
33. Aplikacija prikazuje stranicu za plaćanje sa podacima o uplati i opcijama za preuzimanje uplatnice ili online plaćanje.
34. Građanin bira opciju „Plati online“.
35. Aplikacija prikazuje formular za elektronsko plaćanje.
36. Građanin unosi potrebne podatke za plaćanje karticom.
37. Građanin potvrđuje uplatu.
38. Sistem za elektronsko plaćanje obrađuje transakciju.
39. Sistem potvrđuje uspešno izvršenu uplatu.
40. MUP aplikacija automatski ažurira status takse na „Plaćena“.
41. Aplikacija prikazuje poruku „Uspešno podnet zahtev!“.
42. Građanin bira opciju „Pokaži na listi zahteva“.
43. Aplikacija prikazuje podnet zahtev u sekciji „Moji zahtevi“.
44. Građanin može da pregleda detalje zahteva, uključujući zakazani termin.
45. Kraj slučaja upotrebe.

## Alternativni tokovi

**A1: U koraku 7, ako građanin unese neispravne ili nepotpune podatke:**

- A1.1. Aplikacija označava polja sa greškom.
- A1.2. Aplikacija prikazuje poruku koja objašnjava šta treba ispraviti.
- A1.3. Građanin ispravlja unete podatke.
- A1.4. Slučaj upotrebe se nastavlja od koraka 6 glavnog toka.

**A2: U koraku 10, ako građanin ne potvrdi registraciju putem email poruke:**

- A2.1. Korisnički nalog ostaje neaktiviran.
- A2.2. Građanin može ponovo da otvori email poruku i potvrdi registraciju.
- A2.3. Nakon potvrde, slučaj upotrebe se nastavlja od koraka 11 glavnog toka.

**A3: U koraku 18, ako građanin unese neispravan PIN:**

- A3.1. Aplikacija prikazuje poruku o neispravnom PIN-u.
- A3.2. Građanin ponovo unosi dobijeni PIN.
- A3.3. Slučaj upotrebe se nastavlja od koraka 18 glavnog toka.

**A4: U koraku 28, ako građanin ne pronađe odgovarajući termin:**

- A4.1. Građanin bira drugu policijsku stanicu.
- A4.2. Aplikacija prikazuje dostupne termine za izabranu policijsku stanicu.
- A4.3. Slučaj upotrebe se nastavlja od koraka 29 glavnog toka.

**A5: U koraku 38, ako plaćanje nije uspešno izvršeno:**

- A5.1. Sistem za elektronsko plaćanje obaveštava MUP aplikaciju o neuspešnoj transakciji.
- A5.2. Aplikacija prikazuje poruku o neuspešnom plaćanju.
- A5.3. Građanin može ponovo da pokuša plaćanje.
- A5.4. Slučaj upotrebe se nastavlja od koraka 34 glavnog toka.

**A6: U koraku 20, ako građanin odustane od podnošenja novog zahteva:**

- A6.1. Građanin bira opciju za povratak na početnu stranicu.
- A6.2. Aplikacija se vraća na početnu stranicu korisničkog naloga.
- A6.3. Kraj slučaja upotrebe.

---

# UC02: Podnošenje zahteva za izdavanje lične karte

**Akter:** Građanin (Ema Kovaćs)

**Sekundarni akteri:** MUP aplikacija, Baza podataka MUP-a, Sistem za elektronsko plaćanje, Sistem za zakazivanje termina.

**Okidač:** Građanin otvara MUP aplikaciju, bira mađarski jezik i nakon prijave bira opciju „Lična karta“.

**Preduslov:**
- MUP aplikacija je dostupna i građanin ima pristup internetu.
- Građanin poseduje aktivan korisnički nalog.
- Građanin može da pristupi podacima za prijavu na svoj nalog.
- U aplikaciji je dostupan mađarski jezik.
- Dostupni su servis za proveru podataka, elektronsko plaćanje i sistem za zakazivanje termina.

**Postuslov:** Zahtev za izdavanje lične karte je evidentiran, podaci iz zahteva su provereni, uplata je evidentirana i građaninu je prikazana potvrda sa brojem zahteva i informacijama o izabranom terminu.

**Ulaz:**
- Podaci za prijavu na postojeći korisnički nalog.
- Izbor jezika aplikacije (mađarski).
- Podaci potrebni za zahtev za izdavanje lične karte.
- Ispravljeno prezime u formularu zahteva, ukoliko je potrebno.
- Podaci za plaćanje karticom.
- Podaci za izbor policijske stanice i termina.

**Izlaz:**
- Uspešno prijavljen korisnik.
- Aplikacija prikazana na mađarskom jeziku.
- Evidentiran zahtev za izdavanje lične karte.
- Rezultat provere podataka u MUP evidenciji.
- Potvrda o izvršenoj uplati.
- Zakazan termin za dolazak u policijsku stanicu.
- Potvrda sa brojem i statusom zahteva.

## Glavni tok

1. Građanin otvara MUP aplikaciju.
2. Aplikacija prikazuje početni ekran.
3. Građanin bira opciju za promenu jezika.
4. Aplikacija prikazuje dostupne jezike.
5. Građanin bira mađarski jezik.
6. Aplikacija prikazuje korisnički interfejs i tekstove na mađarskom jeziku.
7. Građanin bira opciju „Prijava“.
8. Aplikacija prikazuje formular za prijavljivanje.
9. Građanin unosi podatke za svoj postojeći korisnički nalog.
10. Aplikacija proverava ispravnost unetih podataka.
11. Aplikacija potvrđuje uspešnu prijavu i prikazuje početnu stranicu korisničkog naloga.
12. Građanin bira opciju „+ Novi zahtev“.
13. Aplikacija prikazuje dostupne vrste zahteva za izdavanje ličnih dokumenata.
14. Građanin bira kategoriju „Lična karta“.
15. Aplikacija prikazuje odgovarajući formular i informacije o postupku.
16. Građanin pregleda prikazane lične podatke.
17. Građanin uočava grešku u prezimenu i ispravlja prezime u formularu zahteva.
18. Aplikacija proverava obavezna polja i format unetih podataka.
19. Aplikacija prosleđuje podatke na proveru u bazu podataka MUP-a.
20. Sistem za proveru vraća rezultat provere podataka.
21. Aplikacija prikazuje rezultat provere i podatke koji se koriste u zahtevu.
22. Građanin pregleda i potvrđuje podatke za zahtev.
23. Aplikacija prikazuje iznos takse i dostupne načine plaćanja.
24. Građanin bira opciju „Plati online“.
25. Aplikacija prikazuje formular za elektronsko plaćanje.
26. Građanin unosi potrebne podatke za plaćanje karticom.
27. Građanin potvrđuje uplatu.
28. Sistem za elektronsko plaćanje obrađuje transakciju.
29. Sistem potvrđuje uspešno izvršenu uplatu.
30. MUP aplikacija evidentira uplatu i ažurira status plaćanja na „Plaćena“.
31. Aplikacija prikazuje dostupne policijske stanice i slobodne termine.
32. Građanin bira policijsku stanicu i odgovarajući slobodan termin.
33. Aplikacija evidentira izabrani termin.
34. Aplikacija prikazuje pregled zahteva, podatke o uplati i zakazanom terminu.
35. Građanin potvrđuje podnošenje zahteva.
36. Aplikacija evidentira zahtev i dodeljuje mu broj.
37. Aplikacija prikazuje potvrdu o uspešno podnetom zahtevu.
38. Građanin može da otvori sekciju „Moji zahtevi“ i pregleda detalje zahteva.
39. Kraj slučaja upotrebe.

## Alternativni tokovi

**A1: U koraku 5, ako građanin ne može da izabere mađarski jezik:**

- A1.1. Aplikacija prikazuje dostupne jezike.
- A1.2. Građanin može da izabere drugi ponuđeni jezik.
- A1.3. Slučaj upotrebe se nastavlja od koraka 6 glavnog toka.

**A2: U koraku 10, ako građanin unese neispravne podatke za prijavu:**

- A2.1. Aplikacija prikazuje poruku o neuspešnoj prijavi.
- A2.2. Građanin ponovo unosi podatke za prijavu.
- A2.3. Slučaj upotrebe se nastavlja od koraka 9 glavnog toka.

**A3: U koraku 18, ako su podaci u formularu nepotpuni ili neispravni:**

- A3.1. Aplikacija označava polja sa greškom.
- A3.2. Aplikacija prikazuje jasnu poruku na izabranom jeziku.
- A3.3. Građanin ispravlja označena polja.
- A3.4. Slučaj upotrebe se nastavlja od koraka 18 glavnog toka.

**A4: U koraku 20, ako provera podataka u MUP evidenciji nije uspešna:**

- A4.1. Aplikacija prikazuje obaveštenje da podaci nisu uspešno provereni.
- A4.2. Građanin proverava podatke unete u formular.
- A4.3. Građanin može da ispravi podatke u zahtevu ili da odustane od nastavka.
- A4.4. Ako ispravi podatke, slučaj upotrebe se nastavlja od koraka 18 glavnog toka.
- A4.5. Ispravka prezimena u formularu predstavlja izmenu podataka u zahtevu i sama po sebi ne znači izmenu zvanične MUP evidencije.

**A5: U koraku 28, ako plaćanje nije uspešno izvršeno:**

- A5.1. Sistem za elektronsko plaćanje obaveštava MUP aplikaciju o neuspešnoj transakciji.
- A5.2. Aplikacija prikazuje poruku o neuspešnom plaćanju.
- A5.3. Građanin može ponovo da pokuša plaćanje.
- A5.4. Slučaj upotrebe se nastavlja od koraka 24 glavnog toka.

**A6: U koraku 31, ako nema slobodnih termina:**

- A6.1. Aplikacija prikazuje obaveštenje da trenutno nema slobodnih termina za izabranu policijsku stanicu.
- A6.2. Građanin bira drugu policijsku stanicu ili kasnije pokušava ponovo.
- A6.3. Aplikacija prikazuje termine za izabranu stanicu.
- A6.4. Slučaj upotrebe se nastavlja od koraka 32 glavnog toka.

**A7: U koraku 35, ako građanin odustane od podnošenja zahteva:**

- A7.1. Aplikacija prikazuje mogućnost povratka ili čuvanja zahteva kao nacrta, ukoliko je ta funkcionalnost omogućena.
- A7.2. Građanin bira željenu opciju.
- A7.3. Ako odustane, zahtev se ne evidentira kao podnet.
- A7.4. Kraj slučaja upotrebe.

---

# UC03: Podnošenje zahteva za izdavanje vozačke dozvole

**Akter:** Građanin (Gavrilo Đorđević)

**Sekundarni akteri:** MUP aplikacija, Sistem za elektronsku identifikaciju, Čitač lične karte, Baza podataka MUP-a, Sistem za elektronsko plaćanje, Sistem za zakazivanje termina.

**Okidač:** Građanin otvara MUP aplikaciju, prijavljuje se kvalifikovanim elektronskim sertifikatom i bira opciju „Vozačka dozvola“.

**Preduslov:**
- MUP aplikacija je dostupna i građanin ima pristup internetu.
- Građanin poseduje kvalifikovani elektronski sertifikat.
- Građanin poseduje odgovarajuću ličnu kartu i čitač kartice ili drugi podržani način korišćenja sertifikata.
- Građanin podnosi prvi zahtev za izdavanje vozačke dozvole.
- Građanin poseduje potrebnu prateću dokumentaciju: potvrdu o položenom vozačkom ispitu, potvrdu o položenoj prvoj pomoći i važeće lekarsko uverenje.
- Dostupni su sistem za proveru podataka, upload dokumenata, elektronsko plaćanje i zakazivanje termina.

**Postuslov:** Zahtev za izdavanje vozačke dozvole je evidentiran, prateća dokumentacija je priložena uz zahtev, uplata i termin su evidentirani, a građanin je dobio potvrdu i informacije o neophodnim fizičkim dolascima u MUP.

**Ulaz:**
- Kvalifikovani elektronski sertifikat.
- Podaci za elektronsku identifikaciju.
- Lični podaci preuzeti ili potvrđeni kroz postupak identifikacije.
- Podaci potrebni za zahtev za izdavanje vozačke dozvole.
- Potvrda o položenom vozačkom ispitu.
- Potvrda o položenoj prvoj pomoći.
- Važeće lekarsko uverenje.
- Podaci za zakazivanje termina.
- Podaci za plaćanje.

**Izlaz:**
- Potvrđena elektronska identifikacija građanina.
- Evidentiran zahtev za izdavanje prve vozačke dozvole.
- Priložena prateća dokumentacija.
- Potvrda o izvršenoj uplati.
- Zakazan termin u policijskoj stanici.
- Potvrda sa brojem i statusom zahteva.
- Informacije o fizičkoj predaji originalnih dokumenata, fotografisanju i preuzimanju dozvole.

## Glavni tok

1. Građanin otvara MUP aplikaciju.
2. Aplikacija prikazuje početni ekran sa dostupnim načinima prijave.
3. Građanin bira prijavu kvalifikovanim elektronskim sertifikatom.
4. Građanin povezuje čitač kartice i postavlja ličnu kartu, odnosno priprema drugi podržani način korišćenja sertifikata.
5. Sistem za elektronsku identifikaciju pokreće proveru sertifikata.
6. Građanin potvrđuje identifikaciju na predviđeni način.
7. Sistem proverava validnost sertifikata.
8. Aplikacija potvrđuje uspešnu identifikaciju i prikazuje početnu stranicu korisničkog naloga.
9. Sistem preuzima ili prikazuje podatke građanina koji su dostupni kroz postupak identifikacije.
10. Građanin bira opciju „+ Novi zahtev“.
11. Aplikacija prikazuje dostupne vrste zahteva za izdavanje dokumenata.
12. Građanin bira kategoriju „Vozačka dozvola“.
13. Aplikacija prikazuje korake postupka i listu potrebne dokumentacije.
14. Građanin bira postupak za izdavanje prve vozačke dozvole.
15. Aplikacija prikazuje elektronski formular.
16. Građanin unosi i proverava tražene podatke.
17. Aplikacija proverava obavezna polja i format unetih podataka.
18. Aplikacija prikazuje deo za prilaganje prateće dokumentacije.
19. Građanin prilaže potvrdu o položenom vozačkom ispitu.
20. Aplikacija proverava da li je dokument uspešno otpremljen i prikazuje njegov status.
21. Građanin prilaže potvrdu o položenoj prvoj pomoći.
22. Aplikacija proverava da li je dokument uspešno otpremljen i prikazuje njegov status.
23. Građanin prilaže važeće lekarsko uverenje.
24. Aplikacija proverava da li je dokument uspešno otpremljen i prikazuje njegov status.
25. Aplikacija prikazuje pregled svih priloženih dokumenata i njihovih statusa.
26. Građanin proverava da li su svi obavezni dokumenti priloženi.
27. Građanin prelazi na zakazivanje termina.
28. Aplikacija prikazuje dostupne policijske stanice i slobodne termine.
29. Građanin bira policijsku stanicu i slobodan jutarnji termin koji mu odgovara.
30. Aplikacija evidentira izabrani termin.
31. Aplikacija prikazuje pregled unetih podataka, priloženih dokumenata, termina i ukupne cene.
32. Građanin proverava prikazane informacije i potvrđuje ih.
33. Aplikacija prikazuje dostupne načine plaćanja.
34. Građanin bira opciju plaćanja karticom.
35. Aplikacija prikazuje formular za elektronsko plaćanje.
36. Građanin unosi potrebne podatke za plaćanje karticom.
37. Građanin potvrđuje uplatu.
38. Sistem za elektronsko plaćanje obrađuje transakciju.
39. Sistem potvrđuje uspešno izvršenu uplatu.
40. MUP aplikacija evidentira uplatu i ažurira status plaćanja na „Plaćena“.
41. Građanin potvrđuje podnošenje zahteva.
42. Aplikacija evidentira zahtev i dodeljuje mu broj.
43. Aplikacija prikazuje potvrdu o uspešno podnetom zahtevu.
44. Aplikacija prikazuje informacije o narednim koracima i fizičkom dolasku u MUP.
45. Građanin dolazi u policijsku stanicu radi fizičke predaje originalnih dokumenata i obavljanja potrebnih biometrijskih radnji, uključujući fotografisanje.
46. Nakon obrade zahteva i izrade dokumenta, građanin dolazi u policijsku stanicu radi preuzimanja vozačke dozvole.
47. Građanin može da prati status zahteva u sekciji „Moji zahtevi“.
48. Kraj slučaja upotrebe.

## Alternativni tokovi

**A1: U koraku 7, ako kvalifikovani elektronski sertifikat nije validan:**

- A1.1. Sistem prikazuje obaveštenje da identifikacija nije uspela.
- A1.2. Građanin proverava karticu, čitač i sertifikat.
- A1.3. Građanin može ponovo da pokrene postupak identifikacije.
- A1.4. Slučaj upotrebe se nastavlja od koraka 3 glavnog toka.

**A2: U koraku 17, ako građanin unese neispravne ili nepotpune podatke:**

- A2.1. Aplikacija označava polja sa greškom.
- A2.2. Aplikacija prikazuje poruku koja objašnjava šta treba ispraviti.
- A2.3. Građanin ispravlja unete podatke.
- A2.4. Slučaj upotrebe se nastavlja od koraka 16 glavnog toka.

**A3: U koracima 19, 21 ili 23, ako upload dokumenta nije uspešan:**

- A3.1. Aplikacija prikazuje poruku o neuspešnom prilaganju dokumenta.
- A3.2. Aplikacija navodi razlog greške, ukoliko je poznat (na primer, nepodržan format ili prekoračena veličina fajla).
- A3.3. Građanin bira ispravan fajl i ponavlja upload.
- A3.4. Slučaj upotrebe se nastavlja od koraka na kojem je prilaganje dokumenta prekinuto.

**A4: U koraku 25, ako nedostaje obavezni dokument:**

- A4.1. Aplikacija označava dokument koji nedostaje.
- A4.2. Aplikacija obaveštava građanina da ne može da nastavi dok ne priloži obaveznu dokumentaciju.
- A4.3. Građanin prilaže dokument koji nedostaje.
- A4.4. Slučaj upotrebe se nastavlja od koraka 25 glavnog toka.

**A5: U koraku 28, ako nema slobodnih termina:**

- A5.1. Aplikacija prikazuje obaveštenje da nema slobodnih termina u izabranoj policijskoj stanici.
- A5.2. Građanin bira drugu policijsku stanicu ili drugi ponuđeni datum.
- A5.3. Aplikacija prikazuje dostupne termine.
- A5.4. Slučaj upotrebe se nastavlja od koraka 29 glavnog toka.

**A6: U koraku 38, ako plaćanje nije uspešno izvršeno:**

- A6.1. Sistem za elektronsko plaćanje obaveštava MUP aplikaciju o neuspešnoj transakciji.
- A6.2. Aplikacija prikazuje poruku o neuspešnom plaćanju.
- A6.3. Građanin proverava podatke za plaćanje i može ponovo da pokuša transakciju.
- A6.4. Slučaj upotrebe se nastavlja od koraka 33 glavnog toka.

**A7: U koraku 41, ako građanin odustane od podnošenja zahteva:**

- A7.1. Aplikacija prikazuje mogućnost povratka na prethodni korak ili čuvanja zahteva kao nacrta, ukoliko je ta funkcionalnost omogućena.
- A7.2. Građanin bira željenu opciju.
- A7.3. Ako odustane, zahtev se ne evidentira kao podnet.
- A7.4. Kraj slučaja upotrebe.

**A8: U koraku 45, ako građanin ne dođe na zakazani termin:**

- A8.1. Zahtev ostaje evidentiran, ali fizički deo postupka nije završen.
- A8.2. Građanin proverava status zahteva i dostupne informacije o daljim koracima.
- A8.3. Ukoliko sistem podržava ponovno zakazivanje, građanin bira novi termin.
- A8.4. Postupak se nastavlja u skladu sa statusom zahteva i pravilima MUP-a.
