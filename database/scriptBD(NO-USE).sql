//Este script lo puse aca como guia de la bd
use gimnasio;

show columns from USUARIO;
select * from USUARIO;
INSERT INTO USUARIO VALUES
(9638661, 'DANIEL RODRIGUEZ ROCA', '69161451', 'dr520878@gmail.com', TRUE, FALSE, FALSE, FALSE, '2004-10-09','M'), -- C
(1052486, 'LEANDRO ALVAREZ RODRIGUEZ', '68806043', 'leandro.ar2003@gmail.com', TRUE, 1, FALSE, FALSE, '2004-10-09','M'), -- C
(8967988, 'GABRIELA TOMICHA PEREZ', '69139278', 'gabriela.3849@gmail.com', TRUE, FALSE, FALSE, FALSE, '2004-10-09','F'), -- C
(5489761, 'PABLO CAMACHO VÁSQUEZ', '78956321', 'pablocamacho.54@gmail.com', TRUE, FALSE, FALSE, FALSE, '2004-10-09','M'), -- C
(9845620, 'VERONICA LANZA CABRERA', '69124781', 'vero_lanza_c9845@gmail.com', TRUE, FALSE, FALSE, FALSE, '2004-10-09','F'), -- C
(6587412, 'ALVARO DIEGO RODRIGUEZ CASTEDO', '78952103', 'alvaro.diego87_rodriguez@gmail.com',TRUE, FALSE, FALSE, FALSE, '2004-10-09','M'), -- C
(8945126, 'YERLIN SAMEJA YABETA', '78951235', 'Sameja_yabeta987456@gmail.com',0, 1, FALSE, FALSE, '2004-10-09','F'), -- I
(9456231, 'RODRIGO ROCHA ORTIZ', '65214878', 'rodrigorocha_rod@gmail.com',0, 1, FALSE, FALSE, '2004-10-09','M'), -- I  
(7896259, 'JUNIOR HURTADO FLORES', '78549565', 'junior_hurtado874569212@gmail.com',0, 1, FALSE, FALSE, '2004-10-09','M'), -- I
(9862513, 'RAUL RODRIGUEZ RIVERO', '73265410', 'rodriguezrivero.ar5498@gmail.com',0, 1, FALSE, FALSE, '2004-10-09','M'), -- I
(6845120, 'LUIS FERNANDO GUASICO DOLEA', '65498787', 'lfgd.luis6549@gmail.com',0, 1, FALSE, FALSE, '2004-10-09','M'), -- I
(5789456, 'ELENA MENACHO PEREZ', '78456256', 'elena_menacho.em782@gmail.com',0, FALSE, FALSE, 1, '2004-10-09','F'), -- A
(8956321, 'JOSE CORRALES HINOJOSA', '75632524', 'luisito_corraleshinojosa@gmail.com',0, FALSE, FALSE, 1, '2004-10-09','M'), -- A
(9895412, 'MARIA RENE CESPEDES CANDIA', '65987413', 'maria_rene_cespedes875@gmail.com',0, FALSE, FALSE, 1, '2004-10-09','F'), -- A
(1234567, 'CARLA SUÁREZ GÓMEZ', '70123456', 'carlasuarez@gmail.com',0, FALSE, 1, FALSE, '2004-10-09','F'); -- N
delete from USUARIO where ID!=1234;

INSERT INTO CLIENTE VALUES
(9638661,'PREMIUM-ANUAL',null,null),
(1052486,'PREMIUM-ANUAL',null,null),
(8967988,'PREMIUM-ANUAL',null,null),
(5489761,'PREMIUM-ANUAL',null,null),
(9845620,'NA',null,null),
(6587412,'NA',null,null);

INSERT INTO ADMINISTRATIVO VALUES
(5789456, 'RECEPCIONISTA','MAÑANA'),
(8956321, 'RECEPCIONISTA','TARDE'),
(9895412, 'RECEPCIONISTA','NOCHE');

INSERT INTO SUSCRIPCION (membresia, plan, descripcion, precio) VALUES
-- Membresía Premium
('Premium', 'Diario', 'Acceso a 5 disciplinas', 15.00),
('Premium', 'Mensual', 'Acceso a 5 disciplinas', 120.00),
('Premium', 'Semestral', 'Acceso a 5 disciplinas', 650.00),
('Premium', 'Anual', 'Acceso a 5 disciplinas', 1200.00),

-- Membresía Estándar
('Estándar', 'Diario', 'Acceso a 2 disciplinas', 10.00),
('Estándar', 'Mensual', 'Acceso a 2 disciplinas', 80.00),
('Estándar', 'Semestral', 'Acceso a 2 disciplinas', 450.00),
('Estándar', 'Anual', 'Acceso a 2 disciplinas', 850.00),

-- Membresía Básica
('Básica', 'Diario', 'Acceso solo a aparatos', 5.00),
('Básica', 'Mensual', 'Acceso solo a aparatos', 50.00),
('Básica', 'Semestral', 'Acceso solo a aparatos', 250.00),
('Básica', 'Anual', 'Acceso solo a aparatos', 450.00);

INSERT INTO PROMOCIONES (ID, Nombre, Tipo, Valor, Estado, Fecha_ini, Fecha_fin, Descripcion) VALUES
(1001, 'Promoción Verano', 'Descuento', 15.00, 'A', '2024-06-01', '2024-08-31', 'Descuento del 15% en todos los planes de membresías por la temporada de verano'),
(1002, 'Black Friday', 'Descuento', 50.00, 'A', '2024-11-25', '2024-12-01', 'Descuento del 50% en la compra de membresías mensuales durante Black Friday');

select * from PROMOCIONES;

show columns from PAGO;
select * from PAGO;
INSERT INTO PAGO VALUES
(2,'T', '2024-07-01', 102.00, 9638661, 5789456, 7, 1001),
(3,'E', '2024-08-10', 850.00, 9638661, 8956321, 9, NULL),
(4,'T', '2024-11-28', 25.00, 8967988, 9895412, 5, 1002),
(5,'T', '2024-10-15', 1200.00, 5489761, 5789456, 3, NULL),
(6,'E', '2024-06-15', 382.50, 9845620, 8956321, 1, 1001),
(7,'E', '2024-09-05', 5.00, 6587412, 9895412, 2, NULL);

INSERT INTO PERFIL (Estado, Tipo, Contrasena, UsuarioID, AdminID) VALUES 
('A', 'C', '15645959', 9638661,5789456),-- C
('A', 'C', '13700836', 1052486,8956321),-- C
('A', 'C', '14191910', 8967988,8956321),-- C
('A', 'C', '18647324', 5489761,8956321),-- C
('A', 'C', '45982167', 9845620,9895412),-- C
('A', 'C', '23458726', 6587412,9895412),-- C
('A', 'I', '21482347', 8945126,8956321),
('A', 'I', '98742614', 9456231,9895412),
('A', 'I', '24875135', 7896259,5789456),
('A', 'I', '75846921', 9862513,5789456),
('A', 'I', '24568725', 6845120,8956321),
('A', 'A', '31025492', 5789456,8956321),
('A', 'A', '35045065', 8956321,5789456),
('A', 'A', '60058460', 9895412,5789456),
('A', 'N', '18746942', 1234567,8956321);