-- Listado de usuarios y tareas filtradas por correo o titulo. 
SELECT u.nombre AS Nombre_usuario, t.titulo AS Tarea, t.descripcion AS Descripcion_Tarea, t.estado, t.fecha_creacion, t.fecha_limite 
FROM usuarios u
JOIN tareas t ON u.id = t.usuario_id 
WHERE t.titulo LIKE '%pull requests%';

--  Inserta un usuario y dos tareas relacionadas usando RETURNING para obtener los id.
INSERT INTO usuarios(nombre,email, password, roles)
VALUES ('Luis usuario', 'Luis@gmail.com', 'changeme', '["ROLE_USER"]');
INSERT INTO tareas(titulo, descripcion, estado, fecha_limite, usuario_id)
VALUES('Estudiar', 'Descripción de ejemplo', 'pendiente', CURRENT_DATE + INTERVAL '2 days', 4),
('Tarea de ejemplo', 'Descripción de ejemplo', 'pendiente', CURRENT_DATE + INTERVAL '2 days', 4)
RETURNING id;

-- Actualiza solamente el estado de una de las tareas a 'completada'.
UPDATE tareas
SET estado = 'completado'
WHERE id = 5;


-- Actualiza el perfil del usuario (nombre, correo y roles) en una única sentencia UPDATE.
UPDATE usuarios
SET  nombre = 'Luis Admin',
	 email = 'luisadmin@gmail.com',
 	 roles = '["ROLE_ADMIN"]'
WHERE id = 4;

--  Elimina una de las tareas; deja la otra para comprobar que el usuario sigue teniendo registros asociados.
DELETE FROM tareas 
WHERE id = 5;
