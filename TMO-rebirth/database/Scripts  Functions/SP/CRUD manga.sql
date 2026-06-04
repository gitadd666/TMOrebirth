use TMOrebirth
go
create procedure sp_manga
@op tinyint,
@idManga int = 0,
@nombre varchar(150) = null, /* se ha de poner como = a null o = "" para los valores que pueden llegar a ser nulos */
@sinopsis varchar(1500) = null,
@rutaPortada varchar(255) = null,
@fechaPublicacion datetime = null,
@idEstado int = 0,
@idAutor int = 0,
@idDemografia int = 0
as
begin

if @op = 1
begin
	select *
	from dbo.Manga
	where idManga = @idManga
end

if @op = 2
begin

set @rutaPortada =
	'C:\xampp\htdocs\TMO-rebirth\public\images\mangas\' +
	replace(@nombre, ' ', '_') +
	'.jpg'

	if not exists (select * from dbo.Manga where idManga = @idManga)
	begin
		declare @maxid int = (select isnull(max(idManga), 0) + 1 from dbo.Manga) /*revisa si el id no es null,
		si lo es lo convierte a 0, vheca el max ve que es 0 le suma 1, si el id no es nulo toma el id maximo y le suma 1 para obetner el sig*/

		insert into dbo.Manga
		values
		(
			@maxid,
			@nombre,
			@sinopsis,
			@rutaPortada,
			@fechaPublicacion,
			getdate(),
			@idEstado,
			@idAutor,
			@idDemografia
		)
	end

	else

	begin
		update dbo.Manga
		set nombre = @nombre,
			sinopsis = @sinopsis,
			rutaPortada = @rutaPortada,
			fechaPublicacion = @fechaPublicacion,
			idEstado = @idEstado,
			idAutor = @idAutor,
			idDemografia = @idDemografia
		where idManga = @idManga
	end

end

if @op = 3

begin
	delete from dbo.Manga
	where idManga = @idManga
end

end

go
use TMOrebirth


exec sp_manga
@op = 2,
@idManga = 0,
@nombre = 'Chinsaw Man',
@sinopsis = 'Historia de denji como el demonio motosierra',
@rutaPortada = '',
@fechaPublicacion = '2022-02-20',
@idEstado = 1,
@idAutor = 1,
@idDemografia = 1
select * from dbo.Manga