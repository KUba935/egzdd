Zadanie 1
SELECT id, imie, nazwisko FROM personel WHERE status = 'policjant';
Zadanie 2
SELECT typ, COUNT(*) AS liczba_pojazdow FROM pojazdy GROUP BY typ;
Zadanie 3 
SELECT personel.id, personel.nazwisko FROM personel LEFT JOIN rejestr ON personel.id = rejestr.id_personel WHERE id_personel IS NULL;
Zadanie 4
INSERT INTO rejestr (id_personel, id_pojazd, data) VALUES (1, 14, CURRENT_DATE);
