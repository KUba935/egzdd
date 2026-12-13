zad1
SELECT id, imie, nazwisko 
FROM personel 
WHERE status = 'policjant';

zad2
SELECT typ, COUNT(*) AS liczba_pojazdow 
FROM pojazdy 
GROUP BY typ;

zad3
SELECT id, nazwisko 
FROM personel 
WHERE id NOT IN (SELECT DISTINCT id FROM rejestr);

zad4
INSERT INTO rejestr (id_personel, id_pojazd, data) 
VALUES (1, 14, CURRENT_DATE);