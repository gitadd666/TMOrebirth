
USE TMOrebirth;
go
-- ESTADO
INSERT INTO Estado VALUES (1, 'En emisión');
INSERT INTO Estado VALUES (2, 'Finalizado');

-- DEMOGRAFIA
INSERT INTO Demografia VALUES (1, 'Shonen', 'Dirigido a jóvenes');
INSERT INTO Demografia VALUES (2, 'Seinen', 'Adultos jóvenes');
INSERT INTO Demografia VALUES (3, 'Shojo', 'Dirigido a chicas');
INSERT INTO Demografia VALUES (4, 'Josei', 'Adultas');

-- CATEGORIA
INSERT INTO Categoria VALUES (1, 'Acción', 'Combates y adrenalina');
INSERT INTO Categoria VALUES (2, 'Aventura', 'Viajes y exploración');
INSERT INTO Categoria VALUES (3, 'Romance', 'Relaciones amorosas');
INSERT INTO Categoria VALUES (4, 'Comedia', 'Humor');
INSERT INTO Categoria VALUES (5, 'Drama', 'Conflictos emocionales');
INSERT INTO Categoria VALUES (6, 'Fantasía', 'Magia y mundos ficticios');
INSERT INTO Categoria VALUES (7, 'Ciencia Ficción', 'Tecnología y futuro');

-- AUTOR
INSERT INTO Autor VALUES (1, 'Eiichiro', NULL, 'Oda');
INSERT INTO Autor VALUES (2, 'Masashi', NULL, 'Kishimoto');
INSERT INTO Autor VALUES (3, 'Hajime', NULL, 'Isayama');
INSERT INTO Autor VALUES (4, 'Gege', NULL, 'Akutami');
INSERT INTO Autor VALUES (5, 'Koyoharu', NULL, 'Gotouge');
go
INSERT INTO Usuario VALUES (1, 'admin', 'admincorreo@gmail.com', 'admin');
go
INSERT INTO Manga VALUES (1,'One Piece','Piratas','/img/op.jpg','2000-01-01','2024-01-01',1,1,1);
INSERT INTO Manga VALUES (2,'Naruto','Ninjas','/img/naruto.jpg','2001-01-01','2024-01-01',2,2,1);
INSERT INTO Manga VALUES (3,'Attack on Titan','Titanes','/img/aot.jpg','2009-01-01','2024-01-01',2,3,2);
INSERT INTO Manga VALUES (4,'Jujutsu Kaisen','Hechiceros','/img/jjk.jpg','2018-01-01','2024-01-01',1,4,1);
INSERT INTO Manga VALUES (5,'Demon Slayer','Demonios','/img/ds.jpg','2016-01-01','2024-01-01',2,5,1);
go
DECLARE @i INT = 6;
WHILE @i <= 30
BEGIN
    INSERT INTO Manga VALUES (
        @i,
        CONCAT('Manga ', @i),
        'Sinopsis genérica',
        CONCAT('/img/manga', @i, '.jpg'),
        '2020-01-01',
        '2024-01-01',
        1,
        1,
        1
    );
    SET @i = @i + 1;
END;
go
DECLARE @m INT = 1;
DECLARE @c INT;
DECLARE @idCap INT = 1;

WHILE @m <= 30
BEGIN
    SET @c = 1;
    WHILE @c <= 5
    BEGIN
        INSERT INTO Capitulo VALUES (
            @idCap,
            @c,
            CONCAT('Capitulo ', @c),
            CONCAT('/manga', @m, '/cap', @c),
            '2024-01-01',
            '2024-01-01',
            @m
        );
        SET @idCap = @idCap + 1;
        SET @c = @c + 1;
    END;
    SET @m = @m + 1;
END;
go
INSERT INTO DetalleManCat VALUES (1,1);
INSERT INTO DetalleManCat VALUES (1,2);
INSERT INTO DetalleManCat VALUES (2,1);
INSERT INTO DetalleManCat VALUES (2,4);
INSERT INTO DetalleManCat VALUES (3,5);
INSERT INTO DetalleManCat VALUES (4,1);
INSERT INTO DetalleManCat VALUES (5,6);
go
INSERT INTO Favorito VALUES (1,1);
INSERT INTO Favorito VALUES (1,2);
INSERT INTO Favorito VALUES (1,3);
INSERT INTO Favorito VALUES (1,4);
INSERT INTO Favorito VALUES (1,5);
go
INSERT INTO Lectura VALUES (1,1,3,'2024-01-01');
INSERT INTO Lectura VALUES (1,2,5,'2024-01-01');
INSERT INTO Lectura VALUES (1,3,2,'2024-01-01');
INSERT INTO Lectura VALUES (1,4,1,'2024-01-01');
INSERT INTO Lectura VALUES (1,5,4,'2024-01-01');