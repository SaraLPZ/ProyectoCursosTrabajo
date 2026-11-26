
<script setup lang="ts">
import { ref,computed  } from 'vue'
import { Head } from '@inertiajs/vue3'
import { BookOpen, ChevronRight, ArrowLeft, Euro, Search } from 'lucide-vue-next'

interface Curso {
    id: number
    nombre?: string
    nombre_curso?: string
    codigo?: string
}

const props = defineProps<{
    cursos: Curso[]
}>()

const cursoSeleccionado = ref<Curso | null>(null)
const busqueda = ref('')

const cursosFiltrados = computed(() => {
    const texto = busqueda.value.toLowerCase().trim()

    return props.cursos.filter(curso => {
        const nombre = curso.nombre ?? curso.nombre_curso ?? ''
        const codigo = curso.codigo ?? ''

        return `${nombre} ${codigo}`.toLowerCase().includes(texto)
    })
})

function seleccionarCurso(curso: Curso) {
    cursoSeleccionado.value = curso
}
</script>

<template>
    <Head title="Gastos por curso" />

    
    <div class="space-y-6 p-6">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">
                Gastos por curso
            </h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Consulta los cursos y el gasto asociado a cada uno.
            </p>
        </div>
        <div v-if="!cursoSeleccionado" class="relative w-full sm:max-w-md">
            <Search
                class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400"
            />
            <input
                v-model="busqueda"
                type="text"
                placeholder="Buscar curso por nombre o código..."
                class="w-full rounded-lg border border-gray-200 bg-white py-2.5 pl-10 pr-4 text-sm outline-none transition focus:border-cyan-500 focus:ring-2 focus:ring-cyan-100 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
            />
        </div>

        <button
            v-if="cursoSeleccionado"
            type="button"
            class="flex items-center gap-2 text-sm text-cyan-700 hover:underline dark:text-cyan-400"
            @click="cursoSeleccionado = null"
        >
            <ArrowLeft class="h-4 w-4" />
            Volver a los cursos
        </button>

        <div v-if="!cursoSeleccionado" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <button
                v-for="curso in cursosFiltrados"
                :key="curso.id"
                type="button"
                class="flex items-center gap-4 rounded-xl border border-gray-200 bg-white p-5 text-left transition hover:border-cyan-500 hover:shadow-sm dark:border-gray-700 dark:bg-gray-900"
                @click="seleccionarCurso(curso)"
            >
                <div class="rounded-lg bg-cyan-50 p-3 text-cyan-700 dark:bg-cyan-950 dark:text-cyan-300">
                    <BookOpen class="h-6 w-6" />
                </div>

                <div class="min-w-0 flex-1">
                    <h2 class="font-medium text-gray-900 dark:text-white">
                        {{ curso.nombre ?? curso.nombre_curso ?? curso.codigo ?? `Curso ${curso.id}` }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Consultar gastos
                    </p>
                </div>

                <ChevronRight class="h-5 w-5 text-gray-400" />
            </button>

            <p
                v-if="cursos.length === 0"
                class="col-span-full py-10 text-center text-gray-500"
            >
                No hay cursos registrados.
            </p>
        </div>

        <div
            v-else
            class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-900"
        >
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">
                {{ cursoSeleccionado.nombre
                    ?? cursoSeleccionado.nombre_curso
                    ?? cursoSeleccionado.codigo
                    ?? `Curso ${cursoSeleccionado.id}` }}
            </h2>

            <div class="mt-6 rounded-lg bg-gray-50 p-5 dark:bg-gray-800">
                <div class="flex items-center gap-3">
                    <Euro class="h-6 w-6 text-cyan-600" />
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Total gastado
                        </p>
                        <p class="mt-1 text-2xl font-semibold text-gray-900 dark:text-white">
                            Pendiente de conectar
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
