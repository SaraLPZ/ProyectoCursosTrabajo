<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    Building2,
    CalendarDays,
    Check,
    Circle,
    Info,
    Monitor,
    Moon,
    Paperclip,
    Pencil,
    Sun,
    Trash2,
    Upload,
    Wrench,
} from 'lucide-vue-next';
import { computed } from 'vue';

interface PliegoItem {
    id: number;
    nombre: string;
    tipo: 'software' | 'material';
    procedencia?: 'centro' | 'alumno' | 'licencia' | 'gratuito';
    completado: boolean;
}

interface Curso {
    id: number;
    nombre: string;
    codigo_especialidad?: string; // p. ej. IFCT0210
    profesor: string;
    dia_comienzo: string;
    dia_final: string;
    aula: string;
    turno: string;
    requisitos?: string;
    descripcion?: string;
    pliego?: PliegoItem[];
}

const props = defineProps<{
    curso: Curso;
}>();

/* ---------- Fechas ---------- */
const parseFecha = (valor: string) =>
    new Date(valor.length === 10 ? `${valor}T00:00:00` : valor);

const formatoLargo = new Intl.DateTimeFormat('es-ES', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
});
const formatoCorto = new Intl.DateTimeFormat('es-ES', {
    day: 'numeric',
    month: 'short',
});

const inicio = computed(() => parseFecha(props.curso.dia_comienzo));
const fin = computed(() => parseFecha(props.curso.dia_final));

const DIA_MS = 1000 * 60 * 60 * 24;

const duracionDias = computed(() =>
    Math.max(1, Math.round((fin.value.getTime() - inicio.value.getTime()) / DIA_MS) + 1),
);

const progreso = computed(() => {
    const total = fin.value.getTime() - inicio.value.getTime();
    if (total <= 0) return 0;
    const transcurrido = Date.now() - inicio.value.getTime();
    return Math.min(100, Math.max(0, Math.round((transcurrido / total) * 100)));
});

const estado = computed(() => {
    const ahora = Date.now();
    if (ahora < inicio.value.getTime()) {
        const dias = Math.ceil((inicio.value.getTime() - ahora) / DIA_MS);
        return {
            etiqueta: 'Próximamente',
            detalle: dias === 1 ? 'Empieza mañana' : `Empieza en ${dias} días`,
            punto: 'bg-amber-500',
        };
    }
    if (ahora > fin.value.getTime() + DIA_MS) {
        return {
            etiqueta: 'Finalizado',
            detalle: 'El curso ha terminado',
            punto: 'bg-slate-400',
        };
    }
    const restantes = Math.max(0, Math.ceil((fin.value.getTime() - ahora) / DIA_MS));
    return {
        etiqueta: 'En curso',
        detalle: restantes === 0 ? 'Termina hoy' : `Quedan ${restantes} días`,
        punto: 'bg-emerald-500',
    };
});

/* ---------- Profesor / turno ---------- */
const iniciales = computed(() =>
    props.curso.profesor
        .split(' ')
        .filter(Boolean)
        .slice(0, 2)
        .map((p) => p[0])
        .join('')
        .toUpperCase(),
);

const esManana = computed(() => props.curso.turno === 'manana');

/* ---------- Pliego ---------- */
const software = computed(() => props.curso.pliego?.filter((i) => i.tipo === 'software') ?? []);
const material = computed(() => props.curso.pliego?.filter((i) => i.tipo === 'material') ?? []);

const totalPliego = computed(() => props.curso.pliego?.length ?? 0);
const completados = computed(() => props.curso.pliego?.filter((i) => i.completado).length ?? 0);
const progresoPliego = computed(() =>
    totalPliego.value ? Math.round((completados.value / totalPliego.value) * 100) : 0,
);

const etiquetaProcedencia: Record<string, string> = {
    centro: 'Lo aporta el centro',
    alumno: 'Lo trae el alumno',
    licencia: 'Requiere licencia',
    gratuito: 'Gratuito',
};

const estiloProcedencia: Record<string, string> = {
    centro: 'bg-indigo-50 text-indigo-700 ring-indigo-100',
    alumno: 'bg-amber-50 text-amber-800 ring-amber-100',
    licencia: 'bg-rose-50 text-rose-700 ring-rose-100',
    gratuito: 'bg-emerald-50 text-emerald-700 ring-emerald-100',
};
</script>

<template>
    <Head :title="curso.nombre" />

    <div class="w-full px-4 py-5 sm:px-6 sm:py-8 lg:px-10 2xl:px-16">
        <!-- MIGAS -->
        <nav class="mb-4 flex items-center gap-2 text-sm text-slate-400">
            <Link href="/cursos" class="transition-colors hover:text-slate-700">Cursos</Link>
            <span>/</span>
            <span class="text-slate-500">{{ curso.nombre }}</span>
        </nav>

        <!-- ================= CABECERA ================= -->
        <header class="rounded-2xl border border-slate-200 bg-white">
            <div class="flex flex-col gap-6 p-4 sm:p-6 lg:p-8">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="min-w-0 flex-1">
                        <span
                            v-if="curso.codigo_especialidad"
                            class="inline-flex items-center rounded-md bg-indigo-50 px-3 py-1.5 font-mono text-base font-semibold tracking-wider text-indigo-700 ring-1 ring-indigo-100 sm:text-lg"
                            title="Código de especialidad"
                        >
                            {{ curso.codigo_especialidad }}
                        </span>
                        <h1 class="mt-3 text-2xl leading-tight font-semibold tracking-tight text-slate-900 sm:text-3xl lg:text-4xl">
                            {{ curso.nombre }}
                        </h1>
                    </div>

                    <div class="flex items-center gap-3 rounded-xl bg-slate-50 px-4 py-2.5 ring-1 ring-slate-200">
                        <span class="relative flex h-2.5 w-2.5">
                            <span
                                v-if="estado.etiqueta === 'En curso'"
                                class="absolute inline-flex h-full w-full animate-ping rounded-full opacity-60"
                                :class="estado.punto"
                            ></span>
                            <span class="relative inline-flex h-2.5 w-2.5 rounded-full" :class="estado.punto"></span>
                        </span>
                        <div class="leading-tight">
                            <p class="text-sm font-medium text-slate-900">{{ estado.etiqueta }}</p>
                            <p class="text-xs text-slate-500">{{ estado.detalle }}</p>
                        </div>
                    </div>
                </div>

                <!-- Datos clave -->
                <dl
                    class="grid grid-cols-1 divide-y divide-slate-200 overflow-hidden rounded-xl border border-slate-200 bg-slate-50/60 sm:grid-cols-3 sm:divide-x sm:divide-y-0"
                >
                    <!-- Profesor -->
                    <div class="flex items-center gap-3 p-4">
                        <span
                            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-sm font-semibold text-indigo-700"
                        >
                            {{ iniciales }}
                        </span>
                        <div class="min-w-0">
                            <dt class="text-xs text-slate-500">Profesor</dt>
                            <dd class="truncate text-base font-medium text-slate-900">{{ curso.profesor }}</dd>
                        </div>
                    </div>

                    <!-- Aula -->
                    <div class="flex items-center gap-3 p-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-slate-100">
                            <Building2 class="h-5 w-5 text-slate-600" />
                        </span>
                        <div class="min-w-0">
                            <dt class="text-xs text-slate-500">Aula</dt>
                            <dd class="truncate text-base font-medium text-slate-900">{{ curso.aula }}</dd>
                        </div>
                    </div>

                    <!-- Turno -->
                    <div class="flex items-center gap-3 p-4">
                        <span
                            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full"
                            :class="esManana ? 'bg-amber-100' : 'bg-violet-100'"
                        >
                            <Sun v-if="esManana" class="h-5 w-5 text-amber-600" />
                            <Moon v-else class="h-5 w-5 text-violet-600" />
                        </span>
                        <div class="min-w-0">
                            <dt class="text-xs text-slate-500">Turno</dt>
                            <dd class="text-base font-medium text-slate-900">{{ esManana ? 'Mañana' : 'Tarde' }}</dd>
                        </div>
                    </div>
                </dl>
            </div>
        </header>

        <!-- ================= PERIODO ================= -->
        <section class="mt-4 rounded-2xl border border-slate-200 bg-white p-4 sm:p-6">
            <div class="flex items-center justify-between gap-3">
                <h2 class="flex items-center gap-2 text-sm font-medium text-slate-700">
                    <CalendarDays class="h-4 w-4 text-slate-400" />
                    Periodo del curso
                </h2>
                <span class="text-sm text-slate-400">{{ duracionDias }} días en total</span>
            </div>

            <div class="mt-5 flex flex-wrap items-end justify-between gap-x-6 gap-y-3">
                <div>
                    <p class="text-xs text-slate-400">Inicio</p>
                    <p class="text-base font-semibold text-slate-900 sm:text-lg">{{ formatoLargo.format(inicio) }}</p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-slate-400">Finalización</p>
                    <p class="text-base font-semibold text-slate-900 sm:text-lg">{{ formatoLargo.format(fin) }}</p>
                </div>
            </div>

            <div class="mt-4">
                <div
                    class="h-2 overflow-hidden rounded-full bg-slate-100"
                    role="progressbar"
                    :aria-valuenow="progreso"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    aria-label="Progreso del curso"
                >
                    <div
                        class="h-full rounded-full bg-indigo-500 transition-all"
                        :style="{ width: progreso + '%' }"
                    ></div>
                </div>
                <div class="mt-2 flex justify-between text-xs text-slate-400">
                    <span>{{ formatoCorto.format(inicio) }}</span>
                    <span class="font-medium text-indigo-600">{{ progreso }}% completado</span>
                    <span>{{ formatoCorto.format(fin) }}</span>
                </div>
            </div>
        </section>

        <!-- ================= CONTENIDO ================= -->
        <div class="mt-4 grid grid-cols-1 gap-4 lg:grid-cols-5 xl:grid-cols-3">
            <!-- IZQUIERDA -->
            <div class="space-y-4 lg:col-span-3 xl:col-span-2">
                <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
                    <h2 class="mb-3 text-sm font-medium text-slate-700">Descripción</h2>
                    <p class="max-w-prose text-sm leading-relaxed text-slate-600">
                        {{ curso.descripcion || 'No se ha definido una descripción para este curso.' }}
                    </p>
                </section>

                <!-- Pliego formativo -->
                <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
                    <div class="mb-1 flex items-center justify-between gap-3">
                        <h2 class="text-sm font-medium text-slate-700">Pliego formativo</h2>
                        <span class="text-sm text-slate-500">
                            <span class="font-semibold text-slate-900">{{ completados }}</span>
                            de {{ totalPliego }} listos
                        </span>
                    </div>
                    <p class="mb-4 text-sm text-slate-400">Lo que el profesor necesita para impartir el curso.</p>

                    <div class="mb-5 h-1.5 overflow-hidden rounded-full bg-slate-100">
                        <div
                            class="h-full rounded-full bg-emerald-500 transition-all"
                            :style="{ width: progresoPliego + '%' }"
                        ></div>
                    </div>

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                        <!-- Software -->
                        <div>
                            <h3 class="mb-2 flex items-center gap-2 text-sm font-medium text-indigo-700">
                                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-indigo-50">
                                    <Monitor class="h-4 w-4" />
                                </span>
                                Software
                                <span class="text-xs font-normal text-slate-400">{{ software.length }}</span>
                            </h3>
                            <ul v-if="software.length" class="space-y-1.5">
                                <li
                                    v-for="item in software"
                                    :key="item.id"
                                    class="flex items-center justify-between gap-2 rounded-lg px-3 py-2.5"
                                    :class="item.completado ? 'bg-emerald-50/60' : 'bg-slate-50'"
                                >
                                    <div class="flex min-w-0 items-center gap-2.5">
                                        <span
                                            class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full"
                                            :class="item.completado ? 'bg-emerald-500 text-white' : 'text-slate-300'"
                                        >
                                            <Check v-if="item.completado" class="h-3 w-3" stroke-width="3" />
                                            <Circle v-else class="h-4 w-4" />
                                        </span>
                                        <span
                                            class="truncate text-sm"
                                            :class="item.completado ? 'font-medium text-slate-800' : 'text-slate-500'"
                                        >
                                            {{ item.nombre }}
                                        </span>
                                    </div>
                                    <span
                                        v-if="item.procedencia"
                                        class="shrink-0 rounded-full px-2 py-0.5 text-xs ring-1 ring-inset"
                                        :class="estiloProcedencia[item.procedencia]"
                                    >
                                        {{ etiquetaProcedencia[item.procedencia] }}
                                    </span>
                                </li>
                            </ul>
                            <p v-else class="rounded-lg border border-dashed border-slate-200 py-5 text-center text-xs text-slate-400">
                                El profesor no ha pedido software.
                            </p>
                        </div>

                        <!-- Material de taller -->
                        <div>
                            <h3 class="mb-2 flex items-center gap-2 text-sm font-medium text-amber-700">
                                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-amber-50">
                                    <Wrench class="h-4 w-4" />
                                </span>
                                Material de taller
                                <span class="text-xs font-normal text-slate-400">{{ material.length }}</span>
                            </h3>
                            <ul v-if="material.length" class="space-y-1.5">
                                <li
                                    v-for="item in material"
                                    :key="item.id"
                                    class="flex items-center justify-between gap-2 rounded-lg px-3 py-2.5"
                                    :class="item.completado ? 'bg-emerald-50/60' : 'bg-slate-50'"
                                >
                                    <div class="flex min-w-0 items-center gap-2.5">
                                        <span
                                            class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full"
                                            :class="item.completado ? 'bg-emerald-500 text-white' : 'text-slate-300'"
                                        >
                                            <Check v-if="item.completado" class="h-3 w-3" stroke-width="3" />
                                            <Circle v-else class="h-4 w-4" />
                                        </span>
                                        <span
                                            class="truncate text-sm"
                                            :class="item.completado ? 'font-medium text-slate-800' : 'text-slate-500'"
                                        >
                                            {{ item.nombre }}
                                        </span>
                                    </div>
                                    <span
                                        v-if="item.procedencia"
                                        class="shrink-0 rounded-full px-2 py-0.5 text-xs ring-1 ring-inset"
                                        :class="estiloProcedencia[item.procedencia]"
                                    >
                                        {{ etiquetaProcedencia[item.procedencia] }}
                                    </span>
                                </li>
                            </ul>
                            <p v-else class="rounded-lg border border-dashed border-slate-200 py-5 text-center text-xs text-slate-400">
                                El profesor no ha pedido material.
                            </p>
                        </div>
                    </div>
                </section>
            </div>

            <!-- DERECHA -->
            <div class="space-y-4 lg:col-span-2 xl:col-span-1">
                <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
                    <h2 class="mb-3 flex items-center gap-2 text-sm font-medium text-slate-700">
                        <Info class="h-4 w-4 text-indigo-400" />
                        Requisitos
                    </h2>
                    <p class="text-sm leading-relaxed text-slate-600">
                        {{ curso.requisitos || 'No existen requisitos definidos.' }}
                    </p>
                </section>

                <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
                    <h2 class="mb-3 flex items-center gap-2 text-sm font-medium text-slate-700">
                        <Paperclip class="h-4 w-4 text-slate-400" />
                        Documentación
                    </h2>
                    <div class="rounded-xl border border-dashed border-slate-200 py-8 text-center">
                        <Upload class="mx-auto mb-2 h-5 w-5 text-slate-300" />
                        <p class="text-sm text-slate-400">Sin archivos adjuntos</p>
                    </div>
                </section>
            </div>
        </div>

        <!-- ================= ACCIONES ================= -->
        <div class="mt-6 flex flex-col-reverse gap-2 border-t border-slate-200 pt-4 sm:flex-row sm:justify-end">
            <Link
                href="#"
                class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-slate-200 px-3.5 py-2 text-sm text-slate-700 transition-colors hover:bg-slate-50 focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:outline-none"
            >
                <Pencil class="h-4 w-4" />
                Editar curso
            </Link>
            <button
                type="button"
                class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-red-100 bg-red-50 px-3.5 py-2 text-sm text-red-600 transition-colors hover:bg-red-100 focus-visible:ring-2 focus-visible:ring-red-400 focus-visible:outline-none"
            >
                <Trash2 class="h-4 w-4" />
                Eliminar
            </button>
        </div>
    </div>
</template>