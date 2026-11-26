
<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { computed, onMounted, onUnmounted, ref } from 'vue';

interface Curso {
    id: number;
    nombre_curso: string;
    aula: string | null;
    turno: string | null;
    dia_comienzo: string | null;
    dia_final: string | null;
}

const props = defineProps<{
    cursos: Curso[];
}>();

// Distribución de las aulas
const aulasPrimeraPlanta = [
    ['6', '5', '4', '3'],
    ['AT 07', '8', '9'],
];

const aulasSegundaPlanta = [
    ['13', '12', '11', '10'],
    ['AT 16', '15', '14'],
];

// Reloj
const ahora = ref(new Date());

const turnoActual = computed(() => {
    const hora = ahora.value.getHours();

    if (hora >= 8 && hora < 15) {
        return 'manana';
    }

    if (hora >= 16 && hora < 21) {
        return 'tarde';
    }

    return null;
});

// Obtener la fecha actual sin problemas de zona horaria
function fechaLocal(fecha: string): Date {
    const [year, month, day] = fecha.split('-').map(Number);
    return new Date(year, month - 1, day);
}

// Comprobar si un aula está ocupada
function cursoEnAula(aula: string): Curso | undefined {
    if (!turnoActual.value) {
        return undefined;
    }

    const hoy = new Date(
        ahora.value.getFullYear(),
        ahora.value.getMonth(),
        ahora.value.getDate()
    );

    return props.cursos.find((curso) => {
        if (!curso.aula || !curso.turno || !curso.dia_comienzo || !curso.dia_final) {
            return false;
        }

        const aulaCoincide =
            curso.aula.trim().toUpperCase() === aula.trim().toUpperCase();

        const turnoCoincide =
            curso.turno.trim().toLowerCase() === turnoActual.value;

        const inicio = fechaLocal(curso.dia_comienzo);
        const fin = fechaLocal(curso.dia_final);

        const fechaCoincide = hoy >= inicio && hoy <= fin;

        return aulaCoincide && turnoCoincide && fechaCoincide;
    });
}

// Actualización automática
let intervaloReloj: ReturnType<typeof setInterval>;
let intervaloCursos: ReturnType<typeof setInterval>;

onMounted(() => {
    intervaloReloj = setInterval(() => {
        ahora.value = new Date();
    }, 60_000);

    intervaloCursos = setInterval(() => {
        router.reload({
            only: ['cursos'],
           
        });
    }, 30_000);
});

onUnmounted(() => {
    clearInterval(intervaloReloj);
    clearInterval(intervaloCursos);
});

// Fecha y hora para mostrar en pantalla
const fechaActual = computed(() => {
    return ahora.value.toLocaleDateString('es-ES', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    });
});

const horaActual = computed(() => {
    return ahora.value.toLocaleTimeString('es-ES', {
        hour: '2-digit',
        minute: '2-digit',
    });
});
</script>

<template>
    <Head title="Directo aulas" />

    <div class="space-y-6 p-6">
        <!-- Cabecera -->
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    Directo aulas
                </h1>

                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    {{ fechaActual }} · {{ horaActual }}
                </p>
            </div>

            <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                <span class="relative flex h-2.5 w-2.5">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-green-400 opacity-75"></span>
                    <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-green-500"></span>
                </span>
                Actualización automática
            </div>
        </div>

        <!-- Turno actual -->
        <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
            <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Turno actual
                    </p>

                    <p class="text-lg font-semibold text-gray-900 dark:text-white">
                        {{
                            turnoActual === 'manana'
                                ? 'Mañana'
                                : turnoActual === 'tarde'
                                  ? 'Tarde'
                                  : 'Sin turno'
                        }}
                    </p>
                </div>

                <p class="text-sm text-gray-500 dark:text-gray-400">
                    {{
                        turnoActual
                            ? 'Mostrando los cursos correspondientes al turno actual'
                            : 'No hay ningún turno activo en este momento'
                    }}
                </p>
            </div>
        </div>

        <!-- Leyenda -->
        <div class="flex flex-wrap gap-5 text-sm">
            <div class="flex items-center gap-2">
                <span class="h-3 w-3 rounded bg-green-500"></span>
                <span class="text-gray-600 dark:text-gray-300">Ocupada</span>
            </div>

            <div class="flex items-center gap-2">
                <span class="h-3 w-3 rounded bg-gray-200 dark:bg-gray-600"></span>
                <span class="text-gray-600 dark:text-gray-300">Libre</span>
            </div>
        </div>

        <!-- Primera planta -->
        <section class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
            <h2 class="mb-5 text-lg font-semibold text-gray-900 dark:text-white">
                Primera planta
            </h2>

            <div class="space-y-5">
                <div
                    v-for="(fila, indice) in aulasPrimeraPlanta"
                    :key="indice"
                    class="grid grid-cols-[repeat(auto-fit,minmax(140px,1fr))] gap-4 w-full"
                >
                    <div
                        v-for="aula in fila"
                        :key="aula"
                        class="flex min-h-32 w-full min-w-0 flex-col items-center justify-center rounded-xl border p-3 text-center transition"
                        :class="
                            cursoEnAula(aula)
                                ? 'border-green-300 bg-green-100 dark:border-green-800 dark:bg-green-950'
                                : 'border-gray-200 bg-gray-100 dark:border-gray-600 dark:bg-gray-700'
                        "
                    >
                        <span class="text-lg font-bold text-gray-900 dark:text-white">
                            {{ aula }}
                        </span>

                        <template v-if="cursoEnAula(aula)">
                            <span class="mt-2 text-xs font-semibold text-green-700 dark:text-green-400">
                                Ocupada
                            </span>

                            <span class="mt-1 text-xs text-gray-600 dark:text-gray-300">
                                {{ cursoEnAula(aula)?.nombre_curso }}
                            </span>
                        </template>

                        <span
                            v-else
                            class="mt-2 text-xs font-semibold text-gray-500 dark:text-gray-400"
                        >
                            Libre
                        </span>
                    </div>
                </div>
            </div>

            <div class="mt-6 rounded-lg bg-gray-100 py-3 text-center text-xs font-medium uppercase tracking-widest text-gray-500 dark:bg-gray-700 dark:text-gray-400">
                Pasillo
            </div>
        </section>

        <!-- Segunda planta -->
        <section class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
            <h2 class="mb-5 text-lg font-semibold text-gray-900 dark:text-white">
                Segunda planta
            </h2>

            <div class="space-y-5">
                <div
                    v-for="(fila, indice) in aulasSegundaPlanta"
                    :key="indice"
                    class="grid grid-cols-[repeat(auto-fit,minmax(140px,1fr))] gap-4 w-full"
                >
                    <div
                        v-for="aula in fila"
                        :key="aula"
                        class="flex min-h-32 w-full min-w-0 flex-col items-center justify-center rounded-xl border p-3 text-center transition"
                        :class="
                            cursoEnAula(aula)
                                ? 'border-green-300 bg-green-100 dark:border-green-800 dark:bg-green-950'
                                : 'border-gray-200 bg-gray-100 dark:border-gray-600 dark:bg-gray-700'
                        "
                    >
                        <span class="text-lg font-bold text-gray-900 dark:text-white">
                            {{ aula }}
                        </span>

                        <template v-if="cursoEnAula(aula)">
                            <span class="mt-2 text-xs font-semibold text-green-700 dark:text-green-400">
                                Ocupada
                            </span>

                            <span class="mt-1 text-xs text-gray-600 dark:text-gray-300">
                                {{ cursoEnAula(aula)?.nombre_curso }}
                            </span>
                        </template>

                        <span
                            v-else
                            class="mt-2 text-xs font-semibold text-gray-500 dark:text-gray-400"
                        >
                            Libre
                        </span>
                    </div>
                </div>
            </div>

            <div class="mt-6 rounded-lg bg-gray-100 py-3 text-center text-xs font-medium uppercase tracking-widest text-gray-500 dark:bg-gray-700 dark:text-gray-400">
                Pasillo
            </div>
        </section>
    </div>
</template>
