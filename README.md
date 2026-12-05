# bookmanagerJohan
Proyecto Final INF5170-20 Programación 3

# Breve explicación de la arquitectura  de programación orientada a objeto:
La lógica de acceso a datos se encuentra encapsulada en clasesTienda y Titulo, cada una responsable de gestionar las operaciones CRUD (Crear, Leer, Actualizar y Eliminar) sobre sus tablas de la base de datos.

La conexión a la base de datos se hace en la clase database, la cual utiliza PDO (PHP Data Objects) para establecer una conexión segura con MySQL mediante sentencias preparadas, reduciendo el riesgo de inyección SQL.

Las propiedades de las clases se declaran como privadas y se manipulan mediante métodos públicos.

Cada modelo oculta los detalles de acceso a datos y expone únicamente métodos como getAll(), getById(), create(), update() y delete().

La misma conexión PDO puede utilizarse en diferentes modelos.

Tienda y Título está separada en archivos independientes, facilitando el mantenimiento y la escalabilidad.

En la capa de presentación se utilizaron vistas desarrolladas con Bootstrap. Los archivos compartidos header.php y footer.php se reutilizan en todas las páginas para mantener una navegación consistente y evitar duplicación de código.

Esta arquitectura permite separar responsabilidades, mejorar la legibilidad del código y facilitar futuras ampliaciones del sistema de gestión de librería.
