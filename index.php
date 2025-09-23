<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Información de Gestión Académica</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        header {
            width: 100%;
            text-align: center;
            margin-bottom: 20px;
        }

        h1 {
            color: #333;
            font-size: 2.5em;
        }
        
        nav {
            background-color: #333;
            width: 100%;
            display: flex;
            justify-content: center;
            padding: 10px 0;
            border-radius: 8px;
        }

        nav a {
            color: #fff;
            text-decoration: none;
            padding: 10px 20px;
            margin: 0 10px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        nav a:hover {
            background-color: #575757;
        }
        
        /* Contenido de la pagina */
        .content-section {
            width: 90%;
            max-width: 1200px;
            margin-top: 20px;
        }

        .content-section h2 {
            text-align: center;
            color: #555;
            font-size: 2em;
            margin-bottom: 20px;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .card {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }
        
        /* Estilos específicos para historias de usuario */
        .card-user-story .card-header {
            font-size: 1.2em;
            font-weight: bold;
            color: #555;
            margin-bottom: 10px;
            border-bottom: 2px solid #eee;
            padding-bottom: 5px;
        }
        
        .card-user-story .card-body p {
            margin: 5px 0;
            line-height: 1.5;
        }
        
        .card-user-story .card-body .keyword {
            font-weight: bold;
            color: #007BFF;
        }

        /* Estilos específicos para diseño de interfaces */
        .card-design-interface {
            text-align: center;
        }

        .card-design-interface img {
            max-width: 100%;
            height: auto;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        
        .card-design-interface .card-description {
            font-style: italic;
            color: #777;
            margin-bottom: 5px;
        }

        .card-design-interface .card-author {
            font-weight: bold;
            color: #333;
        }

    </style>
</head>
<body>

    <header>
        <h1>Sistema de Información de Gestión Académica</h1>
        <nav>
            <a href="#" onclick="showSection('user-stories')">Historias de usuario</a>
            <a href="#" onclick="showSection('interfaces')">Diseño de interfaces</a>
        </nav>
    </header>

    <main class="content-section" id="main-content">
        </main>
    
    <script>
        const userStoriesHTML = `
            <h2>Historias de usuario</h2>
            <div class="cards-grid">
                <div class="card card-user-story" style="background-color: lightblue;">
                    <div class="card-header">Leidy Martinez</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> estudiante,</p>
                        <p><span class="keyword">Quiero</span>  matricularme en línea,</p>
                        <p><span class="keyword">Para</span> evitar trámites presenciales.</p>
                    </div>
                </div>

                <div class="card card-user-story">
                    <div class="card-header">Leidy Martinez</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> estudiante,</p>
                        <p><span class="keyword">Quiero</span> quiero consultar mis calificaciones,</p>
                        <p><span class="keyword">Para</span> evaluar mi rendimiento académico.</p>
                    </div>
                </div>

                <div class="card card-user-story">
                    <div class="card-header">Leidy Martinez</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> estudiante,</p>
                        <p><span class="keyword">Quiero</span> consultar mis calificaciones,</p>
                        <p><span class="keyword">Para</span> saber presentarlos en trámites externos.</p>
                    </div>
                </div>
                
                <div class="card card-user-story">
                    <div class="card-header">Leidy Martinez</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> administrador,</p>
                        <p><span class="keyword">Quiero</span> quiero generar reportes de estudiantes y docentes,</p>
                        <p><span class="keyword">Para</span> apoyar la toma de decisiones.</p>
                    </div>
                </div>

                <div class="card card-user-story">
                    <div class="card-header">Aymar Veliz</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> estudiante,</p>
                        <p><span class="keyword">Quiero</span> me gustaría contar con un sistema web que permita inscribirme en materias y horarios facilmente,</p>
                        <p><span class="keyword">Para</span> evitar filas largas y problemas de administrativos.</p>
                    </div>
                </div>
                
                <div class="card card-user-story">
                    <div class="card-header">Aymar Veliz</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> estudiante,</p>
                        <p><span class="keyword">Quiero</span> tener una plataforma en la que pueda revisar mis calificaciones y promedios en tiempo real,</p>
                        <p><span class="keyword">Para</span> llevar un mejor control de mi rendimiento académico.</p>
                    </div>
                </div>
                <div class="card card-user-story">
                    <div class="card-header">Aymar Veliz</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> estudiante,</p>
                        <p><span class="keyword">Quiero</span> acceder a una aplicacion donde pueda descargar certificados y constancias,</p>
                        <p><span class="keyword">Para</span> evitar trámites presenciales.</p>
                    </div>
                </div>
                <div class="card card-user-story">
                    <div class="card-header">Aymar Veliz</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> estudiante,</p>
                        <p><span class="keyword">Quiero</span> tener una plataforma que me notifique sobre plazos de inscripciones, entrega de tareas y exámenes,</p>
                        <p><span class="keyword">Para</span> organizar mi tiempo y no olvidar fechas.</p>
                    </div>
                </div>
                <div class="card card-user-story">
                    <div class="card-header">Aymar Veliz</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> estudiante,</p>
                        <p><span class="keyword">Quiero</span> usar una aplicacion con interfaz sencilla donde pueda cominicarme con mis docentes y compañeros,</p>
                        <p><span class="keyword">Para</span> resolver dudas y trabajar en equipo de manera más rápida.</p>
                    </div>
                </div>
                 <div class="card card-user-story">
                    <div class="card-header">Corozo Moran</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> estudiante,</p>
                        <p><span class="keyword">Quiero</span> acceder a mis calificaciones en línea para saber mi rendimiento académico sin necesidad de ir a secretaría,</p>
                        <p><span class="keyword">Para</span> agilizar procesos.</p>
                    </div>
                </div>
                 <div class="card card-user-story">
                    <div class="card-header">Corozo Moran</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> docente,</p>
                        <p><span class="keyword">Quiero</span> ingresar las calificaciones de mis estudiantes desde el sistema,</p>
                        <p><span class="keyword">Para</span> que estén disponibles de forma inmediata.</p>
                    </div>
                </div>
                 <div class="card card-user-story">
                    <div class="card-header">Corozo Moran</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> administrador,</p>
                        <p><span class="keyword">Quiero</span> poder inscribir a los estudiantes en las materias disponibles,</p>
                        <p><span class="keyword">Para</span> mantener actualizada la información académica.</p>
                    </div>
                </div>
                 <div class="card card-user-story">
                    <div class="card-header">Corozo Moran</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> estudiante,</p>
                        <p><span class="keyword">Quiero</span> descargar mi certificado de matrícula en PDF,</p>
                        <p><span class="keyword">Para</span> presentarlo cuando sea necesario.</p>
                    </div>
                </div>
                 <div class="card card-user-story">
                    <div class="card-header">Corozo Moran</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> coordinador académico,</p>
                        <p><span class="keyword">Quiero</span> generar reportes de asistencia y rendimiento,</p>
                        <p><span class="keyword">Para</span> tomar decisiones sobre el plan de estudios.</p>
                    </div>
                </div>
                 <div class="card card-user-story">
                    <div class="card-header">Ojeda</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> estudiante,</p>
                        <p><span class="keyword">Quiero</span> inscribirme en las asignaturas disponibles para el próximo semestre desde el sistema,</p>
                        <p><span class="keyword">Para</span> organizar mi horario y asegurar mi cupo sin tener que hacer trámites presenciales.</p>
                    </div>
                </div>
                <div class="card card-user-story">
                    <div class="card-header">Ojeda</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> docente,</p>
                        <p><span class="keyword">Quiero</span> registrar y modificar las calificaciones de mis estudiantes en cada asignatura,</p>
                        <p><span class="keyword">Para</span> que los alumnos puedan consultar sus resultados en tiempo real.</p>
                    </div>
                </div>
                <div class="card card-user-story">
                    <div class="card-header">Ojeda</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> coordinador académico,</p>
                        <p><span class="keyword">Quiero</span> generar reportes consolidados de matrícula, asistencia y rendimiento,</p>
                        <p><span class="keyword">Para</span> evaluar el desempeño general de los estudiantes y planificar mejoras.</p>
                    </div>
                </div>
                <div class="card card-user-story">
                    <div class="card-header">Ojeda</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> estudiante,</p>
                        <p><span class="keyword">Quiero</span> recibir notificaciones automáticas sobre cambios en mi horario, publicación de notas o recordatorios de pago,</p>
                        <p><span class="keyword">Para</span> mantenerme informado y cumplir con mis responsabilidades académicas.</p>
                    </div>
                </div>
                <div class="card card-user-story">
                    <div class="card-header">Ojeda</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> administrador,</p>
                        <p><span class="keyword">Quiero</span> crear, modificar y eliminar cuentas de usuarios con distintos niveles de acceso,</p>
                        <p><span class="keyword">Para</span> garantizar la seguridad y el correcto funcionamiento del sistema.</p>
                    </div>
                </div>
                 <div class="card card-user-story">
                    <div class="card-header">Angel Corozo</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> estudiante,</p>
                        <p><span class="keyword">Quiero</span> desarrollar una plataforma en la cual pueda consultar el horario de clases actualizado,</p>
                        <p><span class="keyword">Para</span> organizar mejor mis actividades diarias dentro y fuera de la universidad.</p>
                    </div>
                </div>
                 <div class="card card-user-story">
                    <div class="card-header">Angel Corozo</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> estudiante,</p>
                        <p><span class="keyword">Quiero</span> crear un sistema donde pueda revisar el historial de materias aprobadas y pendientes,</p>
                        <p><span class="keyword">Para</span> planificar con anticipación mi avance académico.</p>
                    </div>
                </div>
                <div class="card card-user-story">
                    <div class="card-header">Angel Corozo</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> estudiante,</p>
                        <p><span class="keyword">Quiero</span> tener una aplicación donde pueda registrar mis tareas y exámenes,</p>
                        <p><span class="keyword">Para</span> recibir recordatorios que me ayuden a cumplir con todas mis obligaciones académicas.</p>
                    </div>
                </div>
                <div class="card card-user-story">
                    <div class="card-header">Angel Corozo</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> estudiante,</p>
                        <p><span class="keyword">Quiero</span> usar una plataforma que me permita evaluar a los docentes al final de cada semestre,</p>
                        <p><span class="keyword">Para</span> contribuir a la mejora de la calidad educativa en la universidad.</p>
                    </div>
                </div>
                <div class="card card-user-story">
                    <div class="card-header">Angel Corozo</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> estudiante,</p>
                        <p><span class="keyword">Quiero</span> disponer de un sistema donde pueda pagar otros servicios universitarios en línea,</p>
                        <p><span class="keyword">Para</span> evitar trámites presenciales y ahorrar tiempo.</p>
                    </div>
                </div>
            </div>
        `;

        const interfacesHTML = `
            <h2>Diseño de interfaces</h2>
            <div class="cards-grid">
                <div class="card card-design-interface">
                    <img src="img/aimar1.jpeg" alt="Diseño de login para calificaciones">
                    <div class="card-description">Interfaz del perfil de usuario con acceso rápido a su historial de calificaciones.</div>
                    <div class="card-author">Autor: Aymar Velez</div>
                </div>

                <div class="card card-design-interface">
                    <img src="img/aimar2.jpeg" alt="Pagina de matricula">
                    <div class="card-description">Un diseño claro poder matricularme en las materias.</div>
                    <div class="card-author">Autor: Aymar Velez</div>
                </div>

                <div class="card card-design-interface">
                    <img src="img/aimar4.jpeg" alt="Diseño de págines certificaciones">
                    <div class="card-description">Interfaz de certificaciones para verlas y descargar.</div>
                    <div class="card-author">Autor: Aymar Velez</div>
                </div>

                <div class="card card-design-interface">
                    <img src="img/aimar5.jpeg" alt="Diseño de página de tareas">
                    <div class="card-description">Interfaz donde se podrá ver actividades pendientes.</div>
                    <div class="card-author">Autor: Aymar Velez</div>
                </div>
                <div class="card card-design-interface">
                    <img src="img/aimar3.jpeg" alt="Diseño de chat de grupo o compañeros">
                    <div class="card-description">Interfaz donde podremos chatear con compañeros o crear grupos.</div>
                    <div class="card-author">Autor: Aymar Velez</div>
                </div>
                 <div class="card card-design-interface">
                    <img src="img/leidy1.jpeg" alt="Diseño de la inscripción en materias y horarios">
                    <div class="card-description">Interfaz donde podremos matricularnos en las materias y nuestro horario de preferencia.</div>
                    <div class="card-author">Autor: Leidy Martinez</div>
                </div>
                 <div class="card card-design-interface">
                    <img src="img/leidy2.jpeg" alt="Certificado y contancias">
                    <div class="card-description">Interfaz para ver si el estudiante ha complido con sus labores o si tiene algun certificado.</div>
                    <div class="card-author">Autor: Leidy Martinez</div>
                </div>
                 <div class="card card-design-interface">
                    <img src="img/leidy3.jpeg" alt="Reportes del sistema">
                    <div class="card-description">Interfaz donde se podrá generar un reporte hacia un estudiante o un docente.</div>
                    <div class="card-author">Autor: Leidy Martinez</div>
                </div>
                 <div class="card card-design-interface">
                    <img src="img/leidy4.jpeg" alt="Consulta de calificaciones">
                    <div class="card-description">Página donde veremos las notas del estudiante y su periodo donde las consiguió.</div>
                    <div class="card-author">Autor: Leidy Martinez</div>
                </div>
            </div>
        `;
        
        // Función para mostrar la sección correcta
        function showSection(section) {
            const mainContent = document.getElementById('main-content');
            if (section === 'user-stories') {
                mainContent.innerHTML = userStoriesHTML;
            } else if (section === 'interfaces') {
                mainContent.innerHTML = interfacesHTML;
            }
        }
        
        // Muestra las historias de usuario por defecto al cargar la página
        document.addEventListener('DOMContentLoaded', () => {
            showSection('user-stories');
        });

    </script>
</body>
</html>
