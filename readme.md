# ⚖️ Agenda Lex
 
![Estado: terminado](https://img.shields.io/badge/estado-terminado-2e7d32)
![PHP 8](https://img.shields.io/badge/PHP-8-777BB4?logo=php&logoColor=white)
![MySQL 8](https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6-F7DF1E?logo=javascript&logoColor=black)
![Licencia Apache 2.0](https://img.shields.io/badge/licencia-Apache%202.0-blue)
 
**Agenda Lex es una aplicación web para despachos de abogados.** Cada abogado entra con su cuenta y gestiona desde un único panel sus clientes, las tareas de cada cliente y los plazos que vencen, sin hojas de cálculo ni notas sueltas.
 
Es mi proyecto fin de formación, desarrollado entre noviembre y diciembre de 2026 con **PHP orientado a objetos, arquitectura MVC y MySQL**, sin frameworks.
 
> ✅ **Proyecto terminado.** Todas las funcionalidades previstas están desarrolladas: registro, inicio de sesión, recuperación de contraseña por correo, panel principal, clientes, tareas y perfil.
 
![Panel principal de Agenda Lex](doc/img-proyecto/img-resultado/dashboard-resultado.png)
 
## Índice
 
- [Funcionalidades](#funcionalidades)
- [Capturas](#capturas)
- [Tecnologías](#tecnologías)
- [Arquitectura](#arquitectura)
- [Diagrama de clases (UML)](#diagrama-de-clases-uml)
- [Base de datos](#base-de-datos)
- [Seguridad](#seguridad)
- [Instalación en local](#instalación-en-local)
- [Estructura del proyecto](#estructura-del-proyecto)
- [Estado del proyecto](#estado-del-proyecto)
 
## Funcionalidades
 
| Sección | Qué permite hacer |
| --- | --- |
| **Acceso** | Registrarse, iniciar y cerrar sesión, y recuperar la contraseña con un enlace enviado por correo |
| **Dashboard** | Ver el número de clientes activos y de tareas para hoy, pendientes y vencidas; consultar y completar las próximas tareas; ver qué clientes tienen más trabajo pendiente; crear una tarea |
| **Clientes** | Dar de alta, buscar por nombre o apellidos y editar clientes; consultar su ficha con sus tareas; marcarlos como terminados y reabrirlos |
| **Tareas** | Crear tareas con fecha límite, completarlas, borrarlas y filtrarlas por cliente, con su estado: pendiente, vencida o completada |
| **Perfil** | Modificar los datos personales y cambiar la contraseña |
 
Cuando un cliente se marca como terminado, sus tareas dejan de contar en el dashboard y no se le pueden crear tareas nuevas desde su ficha.
 
## Capturas
 
| Clientes | Tareas |
| --- | --- |
| ![Página de clientes](doc/img-proyecto/img-resultado/clientes-resultado.png) | ![Página de tareas](doc/img-proyecto/img-resultado/tareas-resultado.png) |
| **Inicio de sesión** | **Registro** |
| ![Inicio de sesión](doc/img-proyecto/img-resultado/Index_real_inicio_sesion.png) | ![Registro](doc/img-proyecto/img-resultado/index_registrarse.png) |
| **Perfil personal** | **Correo para recuperar la contraseña** |
| ![Perfil personal](doc/img-proyecto/img-resultado/contrase%C3%B1a-resultado.png) | ![Correo de recuperación](doc/img-proyecto/img-resultado/correo-recuperar-contrase%C3%B1a.png) |
 
<details>
<summary><strong>Prototipos iniciales</strong>: el diseño del que partió el proyecto</summary>
<br>
 
| Dashboard | Clientes |
| --- | --- |
| ![Prototipo del dashboard](doc/img-proyecto/img-idea/dashboard.png) | ![Prototipo de clientes](doc/img-proyecto/img-idea/page-clientes.png) |
| **Tareas** | **Inicio de sesión** |
| ![Prototipo de tareas](doc/img-proyecto/img-idea/page_tareas.png) | ![Prototipo del inicio de sesión](doc/img-proyecto/img-idea/inicio.png) |
 
</details>
 
## Tecnologías
 
| Capa | Tecnología |
| --- | --- |
| Backend | PHP 8 orientado a objetos |
| Base de datos | MySQL 8 con PDO |
| Frontend | HTML, CSS y JavaScript (módulos ES6) |
| Correo | PHPMailer 7.5 por SMTP, instalado con Composer |
| Entorno local | Laragon y HeidiSQL |
| Control de versiones | Git y GitHub |
 
## Arquitectura
 
El proyecto sigue el patrón **MVC (modelo, vista, controlador)**. Todas las consultas SQL están en los modelos, y las vistas solo muestran los datos que reciben.
 
```mermaid
flowchart LR
    U([Abogado]) -->|abre una página| P[Páginas<br>public/pages]
    U -->|envía un formulario| C[Controladores<br>private/controlador]
    P -->|piden los datos| C
    P -->|muestran| V[Vistas<br>private/views]
    C --> M[Modelos<br>private/models]
    M -->|PDO| D[(MySQL)]
    C -.->|usan| O[Clases<br>private/class]
    M -->|SMTP| E[PHPMailer]
```
 
| Parte | Responsabilidad |
| --- | --- |
| **Páginas** | Comprueban la sesión, preparan los datos y cargan la vista |
| **Controladores** | Reciben los formularios, llaman al modelo y redirigen al usuario |
| **Modelos** | Ejecutan las consultas a la base de datos |
| **Vistas** | Generan el HTML. El menú lateral es una plantilla común a todas las páginas |
| **Clases** | Representan a las personas y tareas de la aplicación, con su validación |
 
La clase `BBDD` guarda la conexión en una propiedad estática, de modo que cada petición abre **una sola conexión** y todos los modelos la comparten.
 
## Diagrama de clases (UML)
 
La clase abstracta `Persona` reúne los datos y la validación comunes. De ella heredan el abogado, que usa la aplicación, y su cliente.
 
```mermaid
classDiagram
    direction TB
 
    class Persona {
        <<abstract>>
        #int id
        #string nombre
        #string apellidos
        #string correo
        #int telefono
        +__construct(id, nombre, apellidos, correo, telefono)
        -comprobarDatos(nombre, apellidos, correo, telefono) void
        -nombre(nombre) string
        -apellido(apellidos) string
        -mail(mail) string
        -phone(telefono) int
        +getId() string
        +getNombre() string
        +getApellidos() string
        +getCorreo() string
        +getTelefono() string
        +modificarDatos(nombre, apellidos, correo, telefono) void
        +primeraLetraMayuscula(dato) string
    }
 
    class Abogados {
        #array listaCliente
        +__construct(id, nombre, apellidos, correo, telefono, listaCliente)
        +setModificarDatosAbogado(id, nombre, apellidos, correo, telefono) void
        +getFechaHoy() string
    }
 
    class Cliente {
        #string empresa
        #string dniNif
        #array listaTareas
        #bool completarCliente
        +__construct(id, nombre, ..., listaTareas, completarCliente)
        +getEmpresa() string
        +getDniNif() string
        +getListaTareas() array
        +getCompletarCliente() string
        +setCompletarCliente() void
        +setNoCompletarCliente() void
        +setActualizarCliente(nombre, ..., completarCliente) void
        +crearTarea(tituloTarea, descripcionTarea, dificultadTarea) void
    }
 
    class Tareas {
        #string tituloTarea
        #string descripcionTarea
        #string dificultadTarea
        #bool completarTarea
        #date fechaTareaLimite
        +__construct(tituloTarea, ..., completarTarea)
    }
 
    Persona <|-- Abogados : hereda
    Persona <|-- Cliente : hereda
    Abogados "1" o-- "0..*" Cliente : gestiona
    Cliente "1" *-- "0..*" Tareas : tiene
```
 
<sub>Versión en imagen: [`doc/uml-clases.png`](doc/uml-clases.png)</sub>
 
- **Herencia:** `Abogados` y `Cliente` reutilizan los datos y la validación de `Persona`.
- **Agregación:** un abogado gestiona varios clientes.
- **Composición:** cada cliente tiene sus tareas, que no existen sin él.
 
## Base de datos
 
La base de datos `abogados_bbdd` tiene cuatro tablas. La estructura completa, sin datos, está en [`abogados-lex.sql`](abogados-lex.sql).
 
```mermaid
erDiagram
    abogados ||--o{ clientes : "gestiona"
    clientes ||--o{ tareas : "tiene"
    abogados ||..o{ recuperar_password : "solicita"
 
    abogados {
        int id_abogados PK
        varchar nombre_abogados
        varchar apellidos_abogados
        varchar correo_abogados
        int telefono_abogados
        varchar password_abogados "hash"
    }
    clientes {
        int id_clientes PK
        varchar nombre_cliente
        varchar apellidos_clientes
        varchar correo_clientes
        varchar telefono_clientes
        varchar empresa_clientes
        varchar dni_nif_clientes
        tinyint terminado_clientes
        int id_abogado FK
    }
    tareas {
        int id_tareas PK
        varchar titulo_tareas
        varchar descripcion_tareas
        date fecha_tareas
        tinyint terminado_tareas
        int id_cliente FK
    }
    recuperar_password {
        char token_hash PK
        int id_abogado
        datetime caduca
    }
```
 
| Tabla | Qué guarda |
| --- | --- |
| `abogados` | Los usuarios de la aplicación y el hash de su contraseña |
| `clientes` | Los clientes de cada abogado y si están activos o terminados |
| `tareas` | Las tareas de cada cliente, con su fecha límite y su estado |
| `recuperar_password` | Las solicitudes para recuperar la contraseña, con su caducidad |
 
## Seguridad
 
- **Contraseñas con hash:** se guardan con `password_hash()` y se comprueban con `password_verify()`.
- **Consultas preparadas:** los datos del usuario llegan a SQL como parámetros de PDO, lo que evita la inyección SQL.
- **Credenciales fuera del código:** los datos de la base de datos y del correo están en un archivo `.env` que no se sube al repositorio.
- **Datos separados por abogado:** las consultas para ver, editar, completar o borrar comprueban que el registro pertenece al abogado que ha iniciado sesión.
 
Por ejemplo, una tarea solo se borra si su cliente es del abogado conectado:
 
```php
$sql = "DELETE tareas FROM tareas
        JOIN clientes ON tareas.id_cliente = clientes.id_clientes
        WHERE tareas.id_tareas = :idTarea AND clientes.id_abogado = :idAbogado";
 
$stmt = $this->bbdd->prepare($sql);
$stmt->execute([':idTarea' => $idTarea, ':idAbogado' => $idAbogado]);
```
 
### Recuperación de contraseña
 
El enlace del correo lleva un token aleatorio que caduca en una hora. En la base de datos solo se guarda su hash, así que el token no se puede obtener leyendo la tabla.
 
```mermaid
sequenceDiagram
    actor A as Abogado
    participant L as Agenda Lex
    participant B as MySQL
 
    A->>L: Escribe su correo y su teléfono
    L->>B: ¿Coinciden con un abogado?
    B-->>L: Sí
    L->>L: Genera un token aleatorio de 32 bytes
    L->>B: Guarda el hash SHA-256 y la caducidad (1 hora)
    L-->>A: Envía el enlace por correo
    A->>L: Abre el enlace y escribe la contraseña nueva
    L->>B: ¿Existe el hash y no ha caducado?
    B-->>L: Sí
    L->>B: Guarda el hash de la contraseña nueva
    L-->>A: Contraseña cambiada
```
 
## Instalación en local
 
**Requisitos:** [Laragon](https://laragon.org/) (o un entorno con Apache, PHP 8 y MySQL 8) y [Composer](https://getcomposer.org/).
 
1. Clona el repositorio en la carpeta `www` de Laragon. La carpeta debe llamarse `agenda-lex`, porque las rutas de la aplicación dependen de ese nombre:
 
```bash
git clone https://github.com/Javiier99/agenda-lex.git
cd agenda-lex
```
 
2. Instala PHPMailer:
 
```bash
composer install
```
 
3. Importa `abogados-lex.sql` desde HeidiSQL. El archivo crea la base de datos y sus tablas.
 
4. Crea un archivo `.env` en la raíz del proyecto:
 
```ini
# Base de datos
DB_HOST=localhost
DB_NAME=abogados_bbdd
DB_USER=root
DB_PASS=
 
# Correo para recuperar la contraseña (ejemplo con Gmail)
CORREO_HOST=smtp.gmail.com
CORREO_AUTH=true
CORREO_PORT=587
CORREO_USERS=tu-correo@gmail.com
CORREO_PASSWORD=tu-contraseña-de-aplicación
```
 
   Gmail necesita una [contraseña de aplicación](https://support.google.com/accounts/answer/185833), no la contraseña normal de la cuenta.
 
5. Arranca Laragon, abre <http://localhost/agenda-lex/public/pages/public/index.php> y regístrate.
 
## Estructura del proyecto
 
```text
agenda-lex/
├── private/                 # Código del servidor
│   ├── class/               # Persona, Abogados, Cliente y Tareas
│   ├── config/              # Lectura del .env y conexión a la base de datos
│   ├── controlador/         # Controladores
│   ├── models/              # Modelos: consultas SQL y envío del correo
│   └── views/               # Vistas y plantilla del menú lateral
├── public/
│   ├── css/                 # Estilos
│   ├── js/                  # Validación de formularios, ventanas y transiciones
│   ├── pages/
│   │   ├── public/          # Entrada y recuperación de contraseña
│   │   └── private/         # Acceso, dashboard, clientes, tareas y perfil
│   └── src/                 # Iconos y tipografía
├── doc/                     # Diagrama UML, prototipos y capturas
├── abogados-lex.sql         # Estructura de la base de datos
└── composer.json            # Dependencias (PHPMailer)
```
 
## Estado del proyecto
 
**✅ Terminado en diciembre de 2026.**
 
- [x] Prototipos, diagrama de clases UML y modelo de la base de datos
- [x] Arquitectura MVC con conexión PDO compartida
- [x] Registro, inicio y cierre de sesión
- [x] Contraseñas con hash
- [x] Recuperación de contraseña por correo
- [x] Dashboard con el resumen de clientes y tareas
- [x] Gestión de clientes: alta, búsqueda, edición y cambio de estado
- [x] Gestión de tareas: crear, completar, borrar y filtrar por cliente
- [x] Perfil personal con cambio de contraseña
 
## Licencia
 
Este proyecto se distribuye con la [licencia Apache 2.0](LICENSE).
 
---
 
Hecho por **Fco. Javier Delgado** · [LinkedIn](https://www.linkedin.com/in/javier-dr/) · [Portfolio](https://marketingjdr.com/)
 