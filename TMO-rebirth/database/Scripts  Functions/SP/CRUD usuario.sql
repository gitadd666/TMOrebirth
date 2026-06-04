use soft_dinner_ultimate_omega
go

create procedure sp_usuario
@op tinyint,
@idUsuario int = 0,
@nombre varchar(100) = null, /* se ha de poner como = a null o = "" para los valores que pueden llegar a ser nulos */
@correo varchar(150) = null,
@contrasenia varchar(255) = null
as
begin

if @op = 1
begin
	select *
	from dbo.Usuario
	where idUsuario = @idUsuario
end

if @op = 2
begin
	if not exists (select * from dbo.Usuario where idUsuario = @idUsuario)
	begin
		declare @maxid int = (select isnull(max(idUsuario), 0) + 1 from dbo.Usuario) /*revisa si el id no es null,
		si lo es lo convierte a 0, vheca el max ve que es 0 le suma 1, si el id no es nulo toma el id maximo y le suma 1 para obetner el sig*/

		insert into dbo.Usuario
		values (@maxid, @nombre, @correo, @contrasenia)
	end

	else

	begin
		update dbo.Usuario
		set nombre = @nombre,
			correo = @correo,
			contrasenia = @contrasenia
		where idUsuario = @idUsuario
	end

end

if @op = 3

begin
	delete from dbo.Usuario
	where idUsuario = @idUsuario
end

end

go

use TMOrebirth

exec sp_usuario
@op = 2,
@idUsuario = 0,
@nombre = 'pedrito',
@correo = 'pedrito@gmail.com',
@contrasenia = '123456'

select *
from dbo.Usuario