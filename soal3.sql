SELECT nama, alamat, hobi
FROM person
LEFT JOIN hobi
  ON person.id = hobi.person_id;

-- Tabel hobi memiliki relasi dengan tabel person dimana field “id” pada table person sama dengan field “person_id” pada table “hobi”.  Jadi satu orang pada tabel person bisa memiliki beberapa hobi. buat file import.sql yang berisi sql struktur database testdb tersebut