CREATE TABLE IF NOT EXISTS bodegas (
   id_bodega SERIAL PRIMARY KEY NOT NULL,
    nombre_bodega VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS sucursales (

  id_sucursal SERIAL PRIMARY KEY NOT NULL,
  nombre_sucursal VARCHAR(100) NOT NULL,
  bodega_id INTEGER NOT NULL,
  CONSTRAINT sucursales_bodega_id_fk FOREIGN KEY (bodega_id)
  			REFERENCES  bodegas (id_bodega)
			ON UPDATE RESTRICT
            ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS monedas (
id_moneda SERIAL PRIMARY KEY NOT NULL,
 tipo_moneda VARCHAR(10)
);
 
										  
CREATE TABLE  IF NOT EXISTS productos(
    id_producto      SERIAL PRIMARY KEY NOT NULL,
	codigo_producto  VARCHAR(15) UNIQUE NOT NULL,
	nombre_producto  VARCHAR(50) NOT NULL,
	precio           NUMERIC(10, 2)  NOT NULL, --permite 10 cifras a la izquierda y derecha y dos decimales
	descripcion      VARCHAR(1000) NOT NULL,
	materiales_de_producto VARCHAR[] NOT NULL,
	moneda_id        INTEGER  NOT NULL,
	
	CONSTRAINT productos_moneda_id_fk FOREIGN KEY (moneda_id)
   				REFERENCES monedas (id_moneda)
				ON UPDATE RESTRICT
            	ON DELETE RESTRICT
);

SELECT id_producto FROM productos WHERE codigo_producto = 
CREATE TABLE IF NOT EXISTS producto_bodega(
   id SERIAL PRIMARY KEY,
   bodega_id INTEGER NOT NULL,
   producto_id INTEGER NOT NULL,

   CONSTRAINT fk_bodega
        FOREIGN KEY (bodega_id)
        REFERENCES bodegas(id_bodega)
        ON DELETE CASCADE,--se elimina sus asociaciones pero no los productos
	CONSTRAINT fk_producto
	   FOREIGN KEY (producto_id)
	   REFERENCES productos(id_producto)
	    ON DELETE RESTRICT, --se elimina sus asociaciones pero no las bodegas
	 CONSTRAINT unique_producto_bodega
	    UNIQUE (bodega_id, producto_id)
);

ALTER TABLE monedas ALTER COLUMN tipo_moneda TYPE VARCHAR(100);
INSERT INTO monedas (tipo_moneda) VALUES ('DOLAR'),
										  ('EURO'),
										  ('PESO CHILENO'),
										  ('PESO ARGENTINO'),
										  ('DOLAR CANADIENSE');

INSERT INTO bodegas (nombre_bodega) VALUES ('Bodega 1'),
											('Bodega 2'),
 											('Bodega 3'),
											('Bodega 4'),
											('Bodega 5'),
											('Bodega 6'),
											('Bodega 7'),
											('Bodega 8');

INSERT INTO sucursales (nombre_sucursal,bodega_id) VALUES ('sucursal 1',1),
 ('sucursal 2',1),
('sucursal 3',8),
('sucursal 4',7),
 ('sucursal 5',7),
 ('sucursal 6',7),
('sucursal 7',6),
 ('sucursal 8',5),
('sucursal 9',4),
('sucursal 10',3),
 ('sucursal 11',2),
('sucursal 12',8),
('sucursal 13',7),
 ('sucursal 14',3),
('sucursal 15',4);

select *from monedas;

SELECT id_sucursal,nombre_sucursal FROM sucursales WHERE bodega_id =2;


SELECT id_producto  FROM productos WHERE codigo_producto = 'PROD01K';

SELECT * FROM productos;
INSERT INTO productos (codigo_producto,nombre_producto,precio,descripcion,
                       materiales_de_producto,moneda_id)
			VALUES ('PROD01K','Set Comedor',1500,'Elegante el set de comedor de madera natural',
			       ARRAY['Madera','Vidrio']::VARCHAR[],1);	