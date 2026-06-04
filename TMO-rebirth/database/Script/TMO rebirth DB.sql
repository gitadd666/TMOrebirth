CREATE DATABASE TMOrebirth2;
GO

USE TMOrebirth2;
GO

-- =========================
-- TABLAS BASE
-- =========================

CREATE TABLE Estado (
    idEstado INT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL
);

CREATE TABLE Autor (
    idAutor INT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellidoMaterno VARCHAR(100) NULL,
    apellidoPaterno VARCHAR(100) NULL
);

CREATE TABLE Demografia (
    idDemografia INT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion VARCHAR(1500) NOT NULL
);

CREATE TABLE Categoria (
    idCategoria INT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion VARCHAR(1500) NOT NULL
);

CREATE TABLE Usuario (
    idUsuario INT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(150) NOT NULL UNIQUE,
    contrasenia VARCHAR(255) NOT NULL,

    CONSTRAINT CHK_Usuario_Contrasenia
    CHECK (LEN(contrasenia) >= 8)
);

-- =========================
-- MANGA
-- =========================

CREATE TABLE Manga (
    idManga INT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    sinopsis VARCHAR(1500) NOT NULL,
    rutaPortada VARCHAR(255) NOT NULL,
    fechaPublicacion DATETIME NOT NULL,
    fechaRegistro DATETIME NOT NULL,

    idEstado INT NOT NULL,
    idAutor INT NOT NULL,
    idDemografia INT NOT NULL,

    CONSTRAINT FK_Manga_Estado 
        FOREIGN KEY (idEstado) REFERENCES Estado(idEstado),

    CONSTRAINT FK_Manga_Autor 
        FOREIGN KEY (idAutor) REFERENCES Autor(idAutor),

    CONSTRAINT FK_Manga_Demografia 
        FOREIGN KEY (idDemografia) REFERENCES Demografia(idDemografia)
);

-- =========================
-- CAPITULO
-- =========================

CREATE TABLE Capitulo (
    idCapitulo INT PRIMARY KEY,
    numero INT NOT NULL,
    titulo VARCHAR(150) NOT NULL,
    ruta VARCHAR(255) NOT NULL,
    fechaPublicacion DATETIME NOT NULL,
    fechaRegistro DATETIME NOT NULL,

    idManga INT NOT NULL,

    CONSTRAINT FK_Capitulo_Manga 
        FOREIGN KEY (idManga) REFERENCES Manga(idManga),

    CONSTRAINT UQ_Capitulo_Manga_Numero 
        UNIQUE (idManga, numero),

    CONSTRAINT CHK_Capitulo_Numero
        CHECK (numero >= 0)
);

-- =========================
-- RELACIONES
-- =========================

CREATE TABLE DetalleManCat (
    idManga INT NOT NULL,
    idCategoria INT NOT NULL,

    CONSTRAINT PK_DetalleManCat 
        PRIMARY KEY (idManga, idCategoria),

    CONSTRAINT FK_DetalleManCat_Manga 
        FOREIGN KEY (idManga) REFERENCES Manga(idManga),

    CONSTRAINT FK_DetalleManCat_Categoria 
        FOREIGN KEY (idCategoria) REFERENCES Categoria(idCategoria)
);

CREATE TABLE Favorito (
    idUsuario INT NOT NULL,
    idManga INT NOT NULL,

    CONSTRAINT PK_Favorito 
        PRIMARY KEY (idUsuario, idManga),

    CONSTRAINT FK_Favorito_Usuario 
        FOREIGN KEY (idUsuario) REFERENCES Usuario(idUsuario),

    CONSTRAINT FK_Favorito_Manga 
        FOREIGN KEY (idManga) REFERENCES Manga(idManga)
);

CREATE TABLE Lectura (
    idUsuario INT NOT NULL,
    idManga INT NOT NULL,
    idCapitulo INT NOT NULL,
    fechaActualizacion DATETIME NOT NULL,

    CONSTRAINT PK_Lectura 
        PRIMARY KEY (idUsuario, idManga),

    CONSTRAINT FK_Lectura_Usuario 
        FOREIGN KEY (idUsuario) REFERENCES Usuario(idUsuario),

    CONSTRAINT FK_Lectura_Manga 
        FOREIGN KEY (idManga) REFERENCES Manga(idManga),

    CONSTRAINT FK_Lectura_Capitulo 
        FOREIGN KEY (idCapitulo) REFERENCES Capitulo(idCapitulo)
);