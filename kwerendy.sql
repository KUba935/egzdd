Zadanie 1
SELECT id, imie, nazwisko FROM personel WHERE status = 'policjant';
Zadanie 2
SELECT typ, COUNT(*) AS liczba_pojazdow FROM pojazdy GROUP BY typ;