<?php

use App\Http\Controllers\AdminAdminController;
use App\Http\Controllers\AsignarAdminController;
use App\Http\Controllers\CargoAdminController;
use App\Http\Controllers\CarnetAdminController;
use App\Http\Controllers\CarrerasAdminController;
use App\Http\Controllers\CoordinadorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GestionAdminController;
use App\Http\Controllers\MateriasAdminController;
use App\Http\Controllers\NivelAcademicoController;
use App\Http\Controllers\NucleoAdminController;
use App\Http\Controllers\PeriodosAdminController;
use App\Http\Controllers\ProfesorAdminController;
use App\Http\Controllers\ProfesorController;
use App\Http\Controllers\RegisteredAdminController;
use App\Http\Controllers\SeccionAdminController;
use App\Http\Controllers\SesionController;
use App\Http\Controllers\StudentAdminController;
use App\Http\Controllers\TelegramBotController;
use App\Http\Controllers\TituloAcademicoAdminController;
use App\Http\Controllers\TituloAdminController;
use App\Http\Controllers\TrayectosController;
use App\Http\Controllers\UniversityController;
use Illuminate\Support\Facades\Route;

/*
|----------------------------------------------
| Rutas Publicas / Visitantes
|----------------------------------------------
*/

Route::controller(UniversityController::class)->group( function (){
    Route::get('/', 'students');
    Route::match(['get', 'post'], '/detalles-estudiante', 'studentspublicdetails');
    Route::post('/matriculacion', 'studentinscripcion');
    Route::match(['get', 'post'], '/generarpdf', 'generarprocess')->name('generarpdf');
    Route::get('/inscribirse', 'studentPreInscripcion');
    Route::post('/inscribirse', 'studentPreInscripcionStore');
    Route::get('/download-planilla-pregrado/{cedula}', 'studentPlanillaPreInscripcion');
    Route::get('/download-planilla-pregrado/{cedula}/download', 'studentPlanillaPreInscripcionDownload');
});

Route::get('/login', [SesionController::class, 'create'])->name('login');
Route::post('/login', [SesionController::class, 'store']);
Route::post('/logout', [SesionController::class, 'destroy']);

// Telegram Bot Webhook
Route::post('/telegram/webhook', [TelegramBotController::class, 'handle']);

/*
|--------------------------------------------------------------------------
| PANEL ADMINISTRATIVO (Admins & Root)
|--------------------------------------------------------------------------
*/

Route::controller(RegisteredAdminController::class)->middleware(['auth:admins,root', 'no-devolver', 'token'])->group( function(){

    // Panel de Control
    Route::get('/administracion', [DashboardController::class, 'admindashboard'])->name('dashboard.administracion');

    Route::controller(StudentAdminController::class)->prefix('estudiantes')->name('students.')->group(function (){
        // Estudiantes
        Route::get('/', 'studentsadmin')->name('index');
        Route::get('/registro', 'studentadd')->name('create');
        Route::post('/registro', 'studentstore')->name('store');
        Route::get('/informacion/{student}', 'studentsadmindetails')->name('show');
        Route::get('/informacion/{student}/edicion', 'studentedit')->name('edit');
        Route::post('/informacion/guardar', 'savestudentedit')->name('save');
        //Preinscripciones
        Route::post('/preinscripciones', 'abrirInscripciones')->name('preinscripciones');
        Route::get('/aspirant', 'preInscripcion')->name('aspirante');
        Route::get('/aspirante/search', 'preInscripcionSearch')->name('aspirante.search');
        Route::post('/aspirante/registrar', 'preInscripcionRegister')->name('registrar.aspirante');

        Route::get('/estudiantes-calificacion/{student}', 'studentsadmincalification');
        Route::get('/correccion/{nota}/estudiante/{estudiante}/{periodo}/{pensums}', 'correccion');
        Route::post('/save-correccion', 'savecorreccion');
        Route::get('/estudiantes-per', 'per');
    });

    Route::controller(GestionAdminController::class)->prefix('gestion')->name('gestion.')->group(function (){
        Route::get('/aulas', 'aulas')->name('aulas');
        Route::post('/aulas', 'aulaspost')->name('aulas.save');
    });

    // Periodos
    Route::controller(PeriodosAdminController::class)->prefix('periodos-academicos')->name('periodo.')->group(function (){
        Route::get('/periodos', 'periodos')->can('root')->name('index');
        Route::post('/add-periodo', 'addperiodo')->can('root')->name('add');
        Route::post('/inactive-periodo', 'desasignarperiodo')->can('root')->name('desactivar');
    });

    // Nucleos
    Route::controller(NucleoAdminController::class)->name('nucleos.')->group(function (){
        Route::get('/nucleos', 'nucleo')->can('root')->name('index');
        Route::post('/crear-nucleo', 'nucleoadd')->can('root')->name('add');
        Route::get('/autocomplete/nucleos', 'autonucleos')->can('root')->name('autocomplete');
        Route::get('/editar-nucleo/{nucleo}', 'nucleoedit')->can('root')->name('edit');
        Route::post('/save-nucleo/{nucleo}', 'editnucleosave')->can('root')->name('save');
    });

    // Carreras
    Route::controller(CarrerasAdminController::class)->name('carreras.')->group(function(){
        Route::get('/carreras', 'courses')->can('root')->name('index');
        Route::get('/autocomplete', 'autocourses')->can('root')->name('autocompletado');
        Route::post('/carreras-add-post', 'carreraprocess')->can('root')->name('save');
        Route::get('/editar-carrera/{carrera}', 'carreraedit')->can('root')->name('edit');
        Route::post('/savecarrera/{carrera}', 'cambiarcarrera')->can('root')->name('save.edit');
    });

    // Seccion:
    Route::controller(SeccionAdminController::class)->name('secciones.')->group(function(){
        Route::post('/seccionadd', 'seccionadd')->can('root')->name('add');
        Route::get('/secciones', 'seccion')->can('root')->name('index');
        Route::get('/secciones-detalles/{seccion}', 'seccionDetails')->can('root');
    });

    // Profesores
    Route::controller(ProfesorAdminController::class)->name('profesor.')->group(function(){
        Route::get('/nomina-profesores', 'profesornomina');
        Route::get('/registro-profesor', 'teacheradd');
        Route::post('/registro-profesor', 'teacherstore')->name('registro');
        Route::get('/docentes-panel-administrativo/{docentes}', 'teacherinfo');
    });

    // administradores
    Route::controller(AdminAdminController::class)->name('administrador.')->group(function(){
        Route::get('/nomina-administradores', 'admininfo');
        Route::get('/registrar-administrador', 'adminadd')->name('formulario');
        Route::post('/registrar-administrador', 'store')->name('create');
        Route::get('/administrador-panel-administrativo/{administrador}', 'admindetails');
    });

    //Cargo
    Route::controller(CargoAdminController::class)->name('cargo.')->group(function(){
        Route::get('/agregar-cargo', 'cargoadd')->name('index')->can('root');
        Route::post('/agregar-create', 'cargosave')->name('crear')->can('root');
        Route::get('/edit-cargo/{cargo}', 'cargoedit')->can('root');
        Route::post('/save-cargo/{cargo}', 'cargoeditsave')->name('savecargoedit')->can('root');
    });

    // Título
    Route::controller(TituloAdminController::class)->name('titulo.')->group(function(){
        Route::get('/agregar-titulo', 'titulos')->can('root');
        Route::post('/crear-titulo', 'savetitulo')->can('root');
        Route::get('/editar-titulo/{titulo_id}', 'edittitulo')->can('root');
        Route::post('/save-edit-titulo', 'saveedittitulo')->can('root');
    });

    //Materias
    Route::controller(MateriasAdminController::class)->name('materias.')->group(function(){
        Route::get('/materias', 'materias')->can('root');
        Route::get('/editar-materia/{materia}', 'materiaedit')->can('root');
        Route::post('/save-edit/{materia}', 'cambiaredit')->can('root');
        Route::post('/materia', 'materiasadd')->can('root');
    });

    // Asignar
    Route::controller(AsignarAdminController::class)->name('asignar.')->group(function(){
        Route::get('/asignar', 'preasignar')->name('index');
        Route::get('/asignar-form', 'asignar')->name('buscar');
        Route::get('/asignar-profesor', 'asignardocentesave')->name('store');
        Route::post('/asignar-profesor-materia', 'asignardocentesavemateria')->name('save');
        Route::delete('/asignar-profesor/{id}', 'desasignarprofesor')->name('desasignar');
    });

    // titulos académicos de los estudiantes
    Route::controller(TituloAcademicoAdminController::class)->name()->group(function(){
        Route::get('/students-academic-tittle', 'tituloAcademicoUniversitario')->can('root');
        Route::post('/save-titulo-academic', 'tituloAcademicoSave')->can('root');
        Route::get('/editar-titulo-academico/{titulo_id}', 'editartituloacademico')->can('root');
        Route::post('/save-edit-titulo-academic', 'saveeditartituloacademico')->can('root');
    });

    // Carnetización
    Route::controller(CarnetAdminController::class)->name('carnet.')->group(function(){
        Route::get('/carnet-estudiantil', 'index')->name('index');
        Route::get('/diseñar-carnet-estudiantil', 'add')->name('design');
        Route::post('/diseño-carnet-estudiantil', 'submit')->name('submit');
        Route::delete('/diseño-carnet-estudiantil/{uuid}', 'delete')->name('delete');
    });
    Route::controller(NivelAcademicoController::class)->name('academiclavel.')->group(function(){
        Route::get('/nivel-academico', 'index')->name('index');
        Route::post('/nivel-academico', 'add')->name('add');
    });

    // Tramos-Trayectos
    Route::controller(TrayectosController::class)->name('trayectos.')->group(function(){
        Route::get('/trayectos-trimestres-semestres', 'trayectosview')->name('index')->can('root');
        Route::post('/trayectos-trimestres-semestres', 'trayectosadd')->name('add')->can('root');
    });

    Route::get('/backup', 'downloadBackup')->name('backup.download');
    Route::get('/database', 'databaseBackup')->can('root');
    Route::post('/backupadd', 'backupadd')->can('root');
    Route::get('/sendexample/{email}','sendexample')->name('verifymail')->can('root');
    Route::get('/backupdelete/{email}','backupdelete')->name('deletemail')->can('root');
    Route::get('/backupedit/{id}','backupedit')->can('root');
    Route::post('/backupeditsave/','backupeditsave')->can('root');
    Route::post('/backupday','backupday')->can('root');
    //Dashboard and Chart
    Route::get ('/datos-estudiantes', 'datadetails');
    //Descargar Excel
    Route::get('/download-student-list', 'exportStudentData');
    //Generar
    Route::get('/generar-documentos', 'generar');
    Route::post('/submit-student-cedula', 'busquedagenerar');
    Route::post('/submit-student-cedula-record', 'generarrecord');
    Route::post('/generar-pdf-record', 'generarrecordpdf');
    // Route::post('/generarpdf', 'generarprocess')->name('generarpdf');
    Route::get('/generarpdf', 'generarrecarga')->name('generarpdf');
    //config
    //config
    Route::get('/config', 'config');
    Route::delete('/config/{id}', 'eliminarSesion')->name('auth.delete');
    Route::post('/config-save-basic', 'saveconfigbasic');
    //Pensum
    Route::get('/pensum', 'pensum')->can('root');
    Route::get('/pensum-add', 'pensumadd')->can('root');
    Route::post('/pensums', 'pensumstore')->can('root');
    Route::get('/autocomplete/pensum', 'searchpensum')->can('root');
    // cargar notas manualmente
    Route::get('/cargar-notas', 'cargarnotas');
    Route::post('/cargar-notas', 'cargarnotasstore');
});

/*
|--------------------------------------------------------------------------
| PANEL DE PROFESORES
|--------------------------------------------------------------------------
*/

Route::controller(ProfesorController::class)->middleware(['auth:teachers,coordinador'])->group( function(){
    Route::controller(CoordinadorController::class)->prefix('coordinador')->name('coordinador.')->group(function (){
        Route::get('/horario', 'horario')->name('horario')->can('coordinador');
    });
    Route::get('/dashboard', 'board')->name('dashboard');
    // Materias asignadas
    Route::get('/asignaciones', 'asignaciones');
    // Planificacion
    Route::get('/asignacion/{asignacion}/planificacion', 'planificacion');
    Route::post('/asignacion/{asignacion}/planificacion', 'guardarPlanificacion');
    // Calificar estudiante
    Route::get('/calificacion/{asignacion}/estudiante/{estudiante}', 'calificaciones');
    Route::post('/guardar-calificacion', 'guardarcalificacion');
    Route::post('/editar-nota-pdf', 'solicitudedicion');
    // descargar calificaciones
    Route::post('/pdfcalificacion', 'descargarcalificacion');
    //config
    Route::get('/config-teacher', 'config');
    // Route::delete('/config/{id}', 'eliminarSesion')->name('auth.delete');
    // Route::post('/config-save-basic', 'saveconfigbasic');
});
