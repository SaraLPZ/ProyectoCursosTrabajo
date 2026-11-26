<script setup lang="ts">
import { Head, useForm, usePage, Link } from '@inertiajs/vue3';
import { cursos as cursosRoute } from '@/routes';
import { ref, watch, computed } from 'vue';
//Iconos
import {
    Trash2,
    SquarePen,
    Plus,
    X,
    GraduationCap,
    Search,
    Sun,
    Moon,
    User,
    MapPin,
    Calendar,
    MoreHorizontal,
    BookOpen,
} from '@lucide/vue';

//Crear curso
const showModal = ref(false);

const isEditing = ref(false);
const editingId = ref<number | null>(null);

function openModal() {
    showModal.value = true;
}

function closeModal() {
    showModal.value = false;
    isEditing.value = false;
    editingId.value = null;
    form.reset();
}
//Formatear la fecha
function formatDate(date: string) {
    return new Date(date).toLocaleDateString('es-ES', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    });
}

// Fecha corta para la vista compacta: "11 nov 26"
function formatDateShort(date: string) {
    return new Date(date + 'T00:00:00').toLocaleDateString('es-ES', {
        day: '2-digit',
        month: 'short',
        year: '2-digit',
    });
}

const etiquetasEstado = {
    'en-curso': 'En curso',
    pendiente: 'Pendiente',
    finalizado: 'Finalizado',
} as const;

interface Curso {
    id: number;
    nombre_curso: string;
    profesor: string;
    email: string;
    aula: string;
    temario: string;
    turno: string;
    dia_comienzo: string;
    dia_final: string;
    tecnico: string;
    codigo_especialidad: string | null;
}
/* const orden = ref('normal'); */

/* const filteredCursos = computed(() => {
    let cursos = [...props.cursos];

    // Buscar
    if (search.value.trim()) {
        const q = search.value.toLowerCase();

        cursos = cursos.filter((c) =>
            [c.nombre_curso, c.profesor, c.email, c.aula, c.tecnico]
                .filter(Boolean)
                .some((field) => field.toLowerCase().includes(q)),
        );
    }

    // Ordenar
    if (orden.value === 'fecha') {
    const hoy = new Date();
    hoy.setHours(0, 0, 0, 0);

    cursos = cursos
        .filter((curso) => {
            const inicio = new Date(curso.dia_comienzo);
            inicio.setHours(0, 0, 0, 0);

            return inicio >= hoy;
        })
        .sort(
            (a, b) =>
                new Date(a.dia_comienzo).getTime() -
                new Date(b.dia_comienzo).getTime(),
        );
}

    if (orden.value === 'mes') {
        cursos.sort((a, b) => {
            const fechaA = new Date(a.dia_comienzo);
            const fechaB = new Date(b.dia_comienzo);

            if (fechaA.getMonth() === fechaB.getMonth()) {
                return fechaA.getTime() - fechaB.getTime();
            }

            return fechaA.getMonth() - fechaB.getMonth();
        });
    }

    return cursos;
}); */

const page = usePage();
const props = defineProps<{ cursos: Curso[] }>();

const search = ref('');

const filteredCursos = computed(() => {
    let cursos = [...props.cursos];

    // Buscar
    if (search.value.trim()) {
        const q = search.value.toLowerCase();

        cursos = cursos.filter((c) =>
            [c.nombre_curso, c.profesor, c.email, c.aula, c.tecnico, c.codigo_especialidad]
                .filter(Boolean)
                .some((field) => field!.toLowerCase().includes(q)),
        );
    }

    // Orden cronológico: los más antiguos primero
    cursos.sort(
        (a, b) =>
            new Date(a.dia_comienzo + 'T00:00:00').getTime() -
            new Date(b.dia_comienzo + 'T00:00:00').getTime(),
    );

    return cursos;
});

/* const filteredCursos2 = computed(() => {
    let cursos = [...props.cursos];

    // Buscar
    if (search.value.trim()) {
        const q = search.value.toLowerCase();

        cursos = cursos.filter((c) =>
            [c.nombre_curso, c.profesor, c.email, c.aula, c.tecnico]
                .filter(Boolean)
                .some((field) => field.toLowerCase().includes(q)),
        );
    }

    // Ordenar
    if (orden.value === 'fecha') {
        cursos.sort(
            (a, b) =>
                new Date(a.dia_comienzo).getTime() -
                new Date(b.dia_comienzo).getTime(),
        );
    }

    if (orden.value === 'mes') {
        cursos.sort((a, b) => {
            const fechaA = new Date(a.dia_comienzo);
            const fechaB = new Date(b.dia_comienzo);

            if (fechaA.getMonth() === fechaB.getMonth()) {
                return fechaA.getTime() - fechaB.getTime();
            }

            return fechaA.getMonth() - fechaB.getMonth();
        });
    }

    return cursos;
}); */

//Estadísticas
const stats = computed(() => {
    const total = props.cursos.length;
    const manana = props.cursos.filter((c) => c.turno === 'manana').length;
    const tarde = props.cursos.filter((c) => c.turno === 'tarde').length;
    const profesores = new Set(props.cursos.map((c) => c.profesor)).size;

    const hoy = new Date();
    const mesActual = hoy.getMonth();
    const anioActual = hoy.getFullYear();

    const finalizanEsteMes = props.cursos.filter((c) => {
        const fechaFin = new Date(c.dia_final);

        return (
            fechaFin.getMonth() === mesActual &&
            fechaFin.getFullYear() === anioActual
        );
    }).length;

    return {
        total,
        manana,
        tarde,
        profesores,
        finalizanEsteMes,
    };
    
});

// Cursos que finalizan durante el mes actual
const showFinalizanMes = ref(false);

const cursosFinalizanEsteMes = computed(() => {
    const hoy = new Date();

    return props.cursos
        .filter((curso) => {
            const fechaFin = new Date(curso.dia_final + 'T00:00:00');

            return (
                fechaFin.getMonth() === hoy.getMonth() &&
                fechaFin.getFullYear() === hoy.getFullYear()
            );
        })
        .sort(
            (a, b) =>
                new Date(a.dia_final + 'T00:00:00').getTime() -
                new Date(b.dia_final + 'T00:00:00').getTime(),
        );
});

const form = useForm({
    nombre_curso: '',
    profesor: '',
    email: '',
    aula: '',
    temario: '',
    turno: 'manana',
    dia_comienzo: '',
    dia_final: '',
    tecnico: '',
    codigo_especialidad: '',
});

const successMessage = ref<string | null>(null);

watch(
    () => (page.props.flash as any)?.success,
    (value) => {
        if (!value) return;

        successMessage.value = value;

        setTimeout(() => {
            successMessage.value = null;
        }, 3000);
    },
    { immediate: true },
);

function submit() {
    if (isEditing.value && editingId.value) {
        form.put(`/cursos/${editingId.value}`, {
            preserveScroll: true,
            onSuccess: () => {
                form.reset();
                closeModal();
                isEditing.value = false;
                editingId.value = null;
            },
        });
    } else {
        form.post('/cursos', {
            preserveScroll: true,
            onSuccess: () => {
                form.reset();
                closeModal();
            },
        });
    }
}

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Cursos',
                href: cursosRoute(),
            },
        ],
    },
});
//Editar curso valores
function editCurso(curso: Curso) {
    isEditing.value = true;
    editingId.value = curso.id;

    form.nombre_curso = curso.nombre_curso;
    form.profesor = curso.profesor;
    form.email = curso.email;
    form.aula = curso.aula;
    form.temario = curso.temario;
    form.turno = curso.turno;
    form.dia_comienzo = curso.dia_comienzo;
    form.dia_final = curso.dia_final;
    form.tecnico = curso.tecnico;
    form.codigo_especialidad = curso.codigo_especialidad ?? '';

    openModal();
}
//Eliminar curso
function destroy(id: number) {
    if (!confirm('¿Seguro que quieres eliminar este curso?')) return;

    form.delete(`/cursos/${id}`, {
        preserveScroll: true,
    });
}
//Si ha terminado el curso
function cursoFinalizado(fecha: string) {
    const hoy = new Date();
    hoy.setHours(0, 0, 0, 0);

    const fechaFin = new Date(fecha);
    fechaFin.setHours(0, 0, 0, 0);

    return fechaFin < hoy;
}
//Si ha empezado el curso
function cursoEmpezado(fecha: string) {
    const hoy = new Date();
    hoy.setHours(0, 0, 0, 0);

    const fechaInicio = new Date(fecha);
    fechaInicio.setHours(0, 0, 0, 0);

    return fechaInicio <= hoy;
}

// Estado visual del curso
function estadoCurso(curso: Curso) {
    const hoy = new Date();
    hoy.setHours(0, 0, 0, 0);

    const inicio = new Date(curso.dia_comienzo + 'T00:00:00');
    const fin = new Date(curso.dia_final + 'T00:00:00');

    if (fin < hoy) {
        return 'finalizado';
    }

    if (inicio <= hoy) {
        return 'en-curso';
    }

    return 'pendiente';
}

//Obtener el curso de un aula
const turnoActual = computed(() => {
    const hora = new Date().getHours();

    if (hora >= 8 && hora < 15) return 'manana';
    if (hora >= 16 && hora < 21) return 'tarde';

    return null;
});

//Ver si el curso ha empezado o finalizado para directo
function cursoEnAula(aula: string) {
    if (!turnoActual.value) return null;

    return props.cursos.find(
        (curso) =>
            curso.aula.toUpperCase() === aula.toUpperCase() &&
            curso.turno === turnoActual.value &&
            cursoEmpezado(curso.dia_comienzo) &&
            !cursoFinalizado(curso.dia_final),
    );
}
//Variables aulas
const aulasPrimeraPlanta = [
    ['6', '5', '4', '3'],
    ['AT 07', '8', '9'],
];

const aulasSegundaPlanta = [
    ['13', '12', '11', '10'],
    ['AT 16', '15', '14'],
];

//Menú de acciones por fila
const openMenuId = ref<number | null>(null);
function toggleMenu(id: number) {
    openMenuId.value = openMenuId.value === id ? null : id;
}
function closeMenu() {
    openMenuId.value = null;
}
</script>

<template>
    <Head title="Cursos" />

    <div class="min-h-screen bg-slate-50 p-2 lg:p-2" @click="closeMenu">
        <div class="mx-auto flex items-start gap-[10px] p-[20px]">
            <div class="flex-1">
                <!-- FLASH -->
                <Transition
                    enter-active-class="transition duration-200 ease-out"
                    enter-from-class="opacity-0 -translate-y-1"
                    enter-to-class="opacity-100 translate-y-0"
                    leave-active-class="transition duration-150 ease-in"
                    leave-from-class="opacity-100"
                    leave-to-class="opacity-0"
                >
                    <div
                        v-if="successMessage"
                        class="flex items-center gap-3 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800 shadow-sm"
                    >
                        <div
                            class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-500"
                        >
                            <svg
                                class="h-3 w-3 text-white"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="3"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M4.5 12.75l6 6 9-13.5"
                                />
                            </svg>
                        </div>
                        <span class="text-sm font-medium">{{
                            successMessage
                        }}</span>
                    </div>
                </Transition>

                <!-- PANEL PRINCIPAL -->
                
                    <!-- Header del panel -->
                    <div class="flex items-center justify-between px-6 pt-6">
                        <h1 class="text-xl font-semibold text-slate-900">
                            Cursos registrados
                        </h1>

                        <button
                            @click="openModal"
                            class="inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-lg bg-slate-900 px-3.5 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-slate-800 active:bg-slate-950"
                        >
                            <Plus class="h-4 w-4" />
                            Añadir curso
                        </button>
                    </div>

                    <!-- Stat cards -->
                    <!-- Estadísticas compactas -->
                    <div class="flex flex-wrap items-center gap-x-6 gap-y-3 border-b border-slate-200 py-4">
                        <div class="flex items-center gap-2">
                            <span class="text-xl font-bold text-slate-900">{{ stats.total }}</span>
                            <span class="text-xs text-slate-500">Total cursos</span>
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="text-xl font-bold text-emerald-600">{{ stats.manana }}</span>
                            <span class="text-xs text-slate-500">Mañana</span>
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="text-xl font-bold text-violet-600">{{ stats.tarde }}</span>
                            <span class="text-xs text-slate-500">Tarde</span>
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="text-xl font-bold text-slate-900">{{ stats.profesores }}</span>
                            <span class="text-xs text-slate-500">Profesores</span>
                        </div>

                        <div class="relative flex items-center gap-2">
                            <button
                                type="button"
                                @click.stop="showFinalizanMes = !showFinalizanMes"
                                class="flex cursor-pointer items-center gap-2 rounded-lg transition hover:bg-red-50"
                            >
                                <span class="text-xl font-bold text-red-600">
                                    {{ stats.finalizanEsteMes }}
                                </span>

                                <span class="text-xs text-slate-500">
                                    Finalizan este mes
                                </span>

                                <span
                                    class="text-xs text-red-500 transition-transform"
                                    :class="{ 'rotate-180': showFinalizanMes }"
                                >
                                    ▼
                                </span>
                            </button>

                            <!-- Desplegable -->
                            <div
                                v-if="showFinalizanMes"
                                class="absolute top-full right-0 z-40 mt-3 w-80 max-w-[85vw] rounded-xl border border-slate-200 bg-white p-3 shadow-xl"
                                @click.stop
                            >
                                <div class="mb-3 flex items-center justify-between">
                                    <h3 class="text-sm font-semibold text-slate-800">
                                        Cursos que finalizan este mes
                                    </h3>

                                    <button
                                        @click="showFinalizanMes = false"
                                        class="text-slate-400 hover:text-slate-700"
                                    >
                                        ✕
                                    </button>
                                </div>

                                <div
                                    v-if="cursosFinalizanEsteMes.length"
                                    class="max-h-64 space-y-2 overflow-y-auto"
                                >
                                    <Link
                                        v-for="curso in cursosFinalizanEsteMes"
                                        :key="curso.id"
                                        :href="`/cursos/${curso.id}/detail`"
                                        class="flex items-center justify-between gap-3 rounded-lg bg-red-50 px-3 py-2 transition hover:bg-red-100"
                                        @click="showFinalizanMes = false"
                                    >
                                        <span class="min-w-0 text-xs font-medium text-slate-700">
                                            {{ curso.nombre_curso }}
                                        </span>
                                        

                                        <span class="shrink-0 text-xs font-semibold text-red-600">
                                            {{ formatDate(curso.dia_final) }}
                                        </span>
                                        
                                    </Link>
                                </div>

                                <p v-else class="py-4 text-center text-xs text-slate-500">
                                    No hay cursos que finalicen este mes.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Buscador -->
                    <div class="px-6 pt-5">
                        <div class="relative">
                            <Search
                                class="absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-slate-400"
                            />
                            <input
                                v-model="search"
                                type="text"
                                placeholder="Buscar curso, profesor, aula..."
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pr-3 pl-9 text-sm text-slate-700 placeholder:text-slate-400 focus:border-slate-300 focus:bg-white focus:ring-2 focus:ring-slate-900/10 focus:outline-none"
                            />
                        </div>
                        
                    </div>
                    
                    

                    <!-- Lista de cursos -->
                    <!-- Lista de cursos (compacta) -->
<div class="mt-4 px-3 pb-3">
    <!-- Cabecera de columnas (solo escritorio) -->
    <div
        class="hidden gap-3 px-3 pb-1.5 pl-4 text-[11px] font-medium text-slate-400 md:grid md:grid-cols-[1.5rem_minmax(0,2fr)_minmax(0,1.2fr)_5rem_10rem_2rem]"
    >
        <span></span>
        <span>Curso</span>
        <span>Profesor</span>
        <span>Aula</span>
        <span>Fechas</span>
        <span></span>
    </div>

    <div class="space-y-1">
        <div
            v-for="curso in filteredCursos"
            :key="curso.id"
            :title="etiquetasEstado[estadoCurso(curso)]"
            class="group relative flex items-center gap-2.5 rounded-lg border-l-4 px-3 py-1.5 transition-colors md:grid md:grid-cols-[1.5rem_minmax(0,2fr)_minmax(0,1.2fr)_5rem_10rem_2rem] md:gap-3"
            :class="{
                'border-l-emerald-500 bg-emerald-50 hover:bg-emerald-100':
                    estadoCurso(curso) === 'en-curso',
                'border-l-amber-400 bg-amber-50 hover:bg-amber-100':
                    estadoCurso(curso) === 'pendiente',
                'border-l-red-500 bg-red-50 hover:bg-red-100':
                    estadoCurso(curso) === 'finalizado',
            }"
        >
            <!-- Enlace que ocupa toda la fila -->
            <Link
                :href="`/cursos/${curso.id}/detail`"
                class="absolute inset-0 z-0 rounded-lg"
                :aria-label="`Ver detalles de ${curso.nombre_curso}`"
            />

            <!-- Turno -->
            <div
                class="pointer-events-none relative z-10 flex h-6 w-6 shrink-0 items-center justify-center rounded-full"
                :class="
                    curso.turno === 'manana'
                        ? 'bg-amber-100 text-amber-600'
                        : 'bg-violet-100 text-violet-600'
                "
                :title="curso.turno === 'manana' ? 'Mañana' : 'Tarde'"
            >
                <Sun v-if="curso.turno === 'manana'" class="h-3.5 w-3.5" />
                <Moon v-else class="h-3.5 w-3.5" />
            </div>

            <!-- Curso: nombre + código (+ resumen en móvil) -->
            <div class="pointer-events-none relative z-10 min-w-0 flex-1 md:flex-none">
                <div class="flex items-center gap-2">
                    <span
                        class="truncate text-sm font-semibold text-slate-900 group-hover:underline"
                        :title="curso.nombre_curso"
                    >
                        {{ curso.nombre_curso }}
                    </span>
                    <span
                        v-if="curso.codigo_especialidad"
                        class="shrink-0 rounded bg-white/70 px-1.5 py-0.5 font-mono text-[10px] font-semibold text-slate-600"
                    >
                        {{ curso.codigo_especialidad }}
                    </span>
                </div>

                <!-- Solo móvil -->
                <p class="mt-0.5 truncate text-[11px] text-slate-600 md:hidden">
                    {{ curso.profesor }} · {{ curso.aula }} ·
                    {{ formatDateShort(curso.dia_comienzo) }} –
                    {{ formatDateShort(curso.dia_final) }}
                </p>
            </div>

            <!-- Profesor -->
            <span class="pointer-events-none relative z-10 hidden min-w-0 items-center gap-1 text-xs text-slate-600 md:flex">
                <User class="h-3.5 w-3.5 shrink-0" />
                <span class="truncate">{{ curso.profesor }}</span>
            </span>

            <!-- Aula -->
            <span class="pointer-events-none relative z-10 hidden items-center gap-1 text-xs text-slate-600 md:flex">
                <MapPin class="h-3.5 w-3.5 shrink-0" />
                <span class="truncate">{{ curso.aula }}</span>
            </span>

            <!-- Fechas -->
            <span class="pointer-events-none relative z-10 hidden text-xs whitespace-nowrap text-slate-600 tabular-nums md:block">
                {{ formatDateShort(curso.dia_comienzo) }} –
                {{ formatDateShort(curso.dia_final) }}
            </span>

            <!-- Menú de acciones -->
            <div class="relative z-20 shrink-0">
                <button
                    @click.stop="toggleMenu(curso.id)"
                    class="inline-flex h-7 w-7 items-center justify-center rounded-md text-slate-500 transition hover:bg-white hover:text-slate-800"
                    aria-label="Acciones"
                >
                    <MoreHorizontal class="h-4 w-4" />
                </button>

                <Transition
                    enter-active-class="transition duration-100 ease-out"
                    enter-from-class="opacity-0 scale-95"
                    enter-to-class="opacity-100 scale-100"
                    leave-active-class="transition duration-75 ease-in"
                    leave-from-class="opacity-100"
                    leave-to-class="opacity-0"
                >
                    <div
                        v-if="openMenuId === curso.id"
                        @click.stop
                        class="absolute right-0 z-30 mt-1.5 w-40 overflow-hidden rounded-xl border border-slate-200 bg-white py-1 shadow-lg"
                    >
                        <button
                            @click="editCurso(curso); closeMenu();"
                            class="flex w-full items-center gap-2 px-3 py-2 text-left text-sm text-slate-600 hover:bg-slate-50"
                        >
                            <SquarePen class="h-3.5 w-3.5" />
                            Editar
                        </button>
                        <button
                            @click="destroy(curso.id); closeMenu();"
                            class="flex w-full items-center gap-2 px-3 py-2 text-left text-sm text-red-600 hover:bg-red-50"
                        >
                            <Trash2 class="h-3.5 w-3.5" />
                            Eliminar
                        </button>
                    </div>
                </Transition>
            </div>
        </div>

        <!-- Estado vacío -->
        <div
            v-if="filteredCursos.length === 0"
            class="flex flex-col items-center gap-2 py-12 text-center"
        >
            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-100">
                <GraduationCap class="h-5 w-5 text-slate-400" />
            </div>
            <p class="text-sm font-medium text-slate-600">
                {{ props.cursos.length === 0 ? 'No hay cursos creados aún' : 'No se encontraron cursos' }}
            </p>
            <p class="text-sm text-slate-400">
                {{ props.cursos.length === 0 ? 'Añade tu primer curso para empezar' : 'Prueba con otro término de búsqueda' }}
            </p>
        </div>
    </div>
</div>
                </div>
            </div>
            
        </div>

        <!-- MODAL -->
        <Transition
            enter-active-class="transition duration-150 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition duration-100 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="showModal"
                class="fixed inset-0 z-50 flex items-center justify-center p-4"
                @click.stop
            >
                <!-- overlay -->
                <div
                    class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm"
                    @click="closeModal"
                ></div>

                <!-- modal box -->
                <Transition
                    appear
                    enter-active-class="transition duration-200 ease-out"
                    enter-from-class="opacity-0 scale-95"
                    enter-to-class="opacity-100 scale-100"
                >
                    <div
                        class="relative z-10 w-full max-w-xl rounded-2xl bg-white shadow-xl"
                    >
                        <!-- header -->
                        <div
                            class="flex items-center justify-between border-b border-slate-100 px-6 py-4"
                        >
                            <div>
                                <h2
                                    class="text-lg font-semibold text-slate-900"
                                >
                                    {{
                                        isEditing
                                            ? 'Editar curso'
                                            : 'Crear curso'
                                    }}
                                </h2>
                                <p class="text-sm text-slate-500">
                                    {{
                                        isEditing
                                            ? 'Actualiza los datos del curso seleccionado'
                                            : 'Rellena los datos para registrar un nuevo curso'
                                    }}
                                </p>
                            </div>

                            <button
                                @click="closeModal"
                                class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-600"
                            >
                                <X class="h-4 w-4" />
                            </button>
                        </div>

                        <!-- form -->
                        <form
                            @submit.prevent="submit"
                            class="grid gap-4 px-6 py-5"
                        >
                            <div class="grid grid-cols-3 gap-4">
                                <div class="col-span-2 grid gap-1.5">
                                    <label class="text-xs font-medium text-slate-600">Nombre del curso</label>
                                    <input
                                        v-model="form.nombre_curso"
                                        placeholder="Ej. Desarrollo Web Full Stack"
                                        class="rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-slate-400 focus:ring-2 focus:ring-slate-900/10 focus:outline-none"
                                    />
                                </div>

                                <div class="grid gap-1.5">
                                    <label class="text-xs font-medium text-slate-600">Código</label>
                                    <input
                                        v-model="form.codigo_especialidad"
                                        @input="form.codigo_especialidad = form.codigo_especialidad.toUpperCase()"
                                        maxlength="20"
                                        placeholder="IFCT0210"
                                        class="rounded-lg border border-slate-200 px-3 py-2 font-mono text-sm text-slate-800 placeholder:text-slate-400 focus:border-slate-400 focus:ring-2 focus:ring-slate-900/10 focus:outline-none"
                                    />
                                    <p v-if="form.errors.codigo_especialidad" class="text-xs text-red-600">
                                        {{ form.errors.codigo_especialidad }}
                                    </p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="grid gap-1.5">
                                    <label
                                        class="text-xs font-medium text-slate-600"
                                        >Profesor</label
                                    >
                                    <input
                                        v-model="form.profesor"
                                        placeholder="Nombre del profesor"
                                        class="rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-slate-400 focus:ring-2 focus:ring-slate-900/10 focus:outline-none"
                                    />
                                </div>
                                <div class="grid gap-1.5">
                                    <label
                                        class="text-xs font-medium text-slate-600"
                                        >Email</label
                                    >
                                    <input
                                        v-model="form.email"
                                        type="email"
                                        placeholder="email@gmail.com"
                                        class="rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-slate-400 focus:ring-2 focus:ring-slate-900/10 focus:outline-none"
                                    />
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="grid gap-1.5">
                                    <label
                                        class="text-xs font-medium text-slate-600"
                                        >Aula</label
                                    >
                                    <input
                                        v-model="form.aula"
                                        placeholder="Ej. A-204"
                                        class="rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-slate-400 focus:ring-2 focus:ring-slate-900/10 focus:outline-none"
                                    />
                                </div>
                                <div class="grid gap-1.5">
                                    <label
                                        class="text-xs font-medium text-slate-600"
                                        >Turno</label
                                    >
                                    <select
                                        v-model="form.turno"
                                        class="rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-800 focus:border-slate-400 focus:ring-2 focus:ring-slate-900/10 focus:outline-none"
                                    >
                                        <option value="manana">Mañana</option>
                                        <option value="tarde">Tarde</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid gap-1.5">
                                <label
                                    class="text-xs font-medium text-slate-600"
                                    >Temario</label
                                >
                                <input
                                    v-model="form.temario"
                                    placeholder="Contenidos principales del curso"
                                    class="rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-slate-400 focus:ring-2 focus:ring-slate-900/10 focus:outline-none"
                                />
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="grid gap-1.5">
                                    <label
                                        class="text-xs font-medium text-slate-600"
                                        >Fecha de inicio</label
                                    >
                                    <input
                                        type="date"
                                        v-model="form.dia_comienzo"
                                        class="rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-800 focus:border-slate-400 focus:ring-2 focus:ring-slate-900/10 focus:outline-none"
                                    />
                                </div>
                                <div class="grid gap-1.5">
                                    <label
                                        class="text-xs font-medium text-slate-600"
                                        >Fecha de fin</label
                                    >
                                    <input
                                        type="date"
                                        v-model="form.dia_final"
                                        class="rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-800 focus:border-slate-400 focus:ring-2 focus:ring-slate-900/10 focus:outline-none"
                                    />
                                </div>
                            </div>

                            <div class="grid gap-1.5">
                                <label
                                    class="text-xs font-medium text-slate-600"
                                    >Técnico</label
                                >
                                <!-- Ver si se puede cambiar a un select -->
                                <input
                                    v-model="form.tecnico"
                                    placeholder="Nombre del técnico responsable"
                                    class="rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-slate-400 focus:ring-2 focus:ring-slate-900/10 focus:outline-none"
                                />
                            </div>

                            <div
                                class="mt-2 flex justify-end gap-2 border-t border-slate-100 pt-4"
                            >
                                <button
                                    type="button"
                                    @click="closeModal"
                                    class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50"
                                >
                                    Cancelar
                                </button>

                                <button
                                    :disabled="form.processing"
                                    class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-slate-800 disabled:cursor-not-allowed disabled:opacity-60"
                                >
                                    {{
                                        isEditing
                                            ? 'Guardar cambios'
                                            : 'Crear curso'
                                    }}
                                </button>
                            </div>
                        </form>
                    </div>
                </Transition>
            </div>
        </Transition>
</template>
