use TMOrebirth
go

create procedure sp_capitulo
@op tinyint,
@idCapitulo int = 0,
@numero int = 0,
@titulo varchar(150) = null, /* se ha de poner como = a null o = "" para los valores que pueden llegar a ser nulos */
@ruta varchar(255) = null,
@fechaPublicacion datetime = null,
@idManga int = 0
as
begin

if @op = 1
begin
	select *
	from dbo.Capitulo
	where idCapitulo = @idCapitulo
end

if @op = 2
begin

	declare @nombreManga varchar(150)

	select @nombreManga = nombre
	from dbo.Manga
	where idManga = @idManga

	set @ruta =
	'C:\xampp\htdocs\TMO-rebirth\storage\' +
	@nombreManga +
	'\Capitulo ' +
	cast(@numero as varchar(10))

	if not exists (select * from dbo.Capitulo where idCapitulo = @idCapitulo)
	begin
		declare @maxid int = (select isnull(max(idCapitulo), 0) + 1 from dbo.Capitulo) /*revisa si el id no es null,
		si lo es lo convierte a 0, vheca el max ve que es 0 le suma 1, si el id no es nulo toma el id maximo y le suma 1 para obetner el sig*/

		insert into dbo.Capitulo
		values
		(
			@maxid,
			@numero,
			@titulo,
			@ruta,
			@fechaPublicacion,
			getdate(),
			@idManga
		)
	end

	else

	begin
		update dbo.Capitulo
		set numero = @numero,
			titulo = @titulo,
			ruta = @ruta,
			fechaPublicacion = @fechaPublicacion,
			idManga = @idManga
		where idCapitulo = @idCapitulo
	end

end

if @op = 3

begin
	delete from dbo.Capitulo
	where idCapitulo = @idCapitulo
end

end

go
use TMOrebirth
exec  sp_capitulo

@op =2,
@numero = 6,
@titulo= 'go merry',
@fechaPublicacion = '2000-02-02',
@idManga = 1
select titulo from dbo.Capitulo where idManga=1