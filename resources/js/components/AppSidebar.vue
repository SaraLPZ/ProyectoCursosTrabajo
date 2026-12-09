<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
<<<<<<< HEAD
    BookCopy,
    BookOpen,
    Clock,
    DoorOpen,
    FolderGit2,
    GraduationCap,
    LayoutGrid,
    ListTodo,
    Package,
=======
    BookOpen,
    FolderGit2,
    LayoutGrid,
    Book,
    CalendarDays,
    ClipboardCheck,
    Users,
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e
} from '@lucide/vue';
import AppLogo from '@/components/AppLogo.vue';
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
<<<<<<< HEAD
import {
    dashboard,
    cursos,
    ediciones,
    profesores,
    aulas,
    turnos,
    pliego,
} from '@/routes';
import todo from '@/routes/todo';

import type { NavItem } from '@/types';

const mainNavItems: NavItem[] = [
    {
        title: 'Dashbard',
=======
//en estos imports de dashboard, cursos, calendario etc, solo funciona con el comando php artisan wayfinder:generate,
//y si existe en web.php algo como esto en el name Route::get('/alumnos',[AlumnoController::class,'index'])->name('alumnos');
//tiene que haber un name->(alumnos) para que renderice bien, sino da error
import {
    dashboard,
    cursos,
    aulas,
    calendario,
    users,
    alumnos,
    faltas,
    materiales
} from '@/routes';
import type { NavItem } from '@/types';

//Obtener el usuario, para asignarle permisos
const page = usePage();
const user = page.props.auth.user as any;

const mainNavItems: NavItem[] = [
    {
        title: 'Dashboard',
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e
        href: dashboard(),
        icon: LayoutGrid,
    },
    {
        title: 'Cursos',
        href: cursos(),
<<<<<<< HEAD
        icon: LayoutGrid,
    },
    {
        title: 'Software y materiales',
        href: pliego(),
        icon: Package,
    },
    {
        title: 'Ediciones',
        href: ediciones(),
        icon: BookCopy,
    },
    {
        title: 'Profesores',
        href: profesores(),
        icon: GraduationCap,
=======
        icon: Book,
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e
    },
    {
        title: 'Aulas',
        href: aulas(),
<<<<<<< HEAD
        icon: DoorOpen,
    },
    {
        title: 'Turnos',
        href: turnos(),
        icon: Clock,
    },
    {
        title: 'To-do',
        href: todo.index(),
        icon: ListTodo,
    },
=======
        icon: Book,
    },
    {
        title: 'Calendario',
        href: calendario(),
        icon: CalendarDays,
    },
    {
        title: 'Alumnos',
        href: alumnos(),
        icon: Users,
    },
    {
        title: 'Faltas',
        href: faltas(),
        icon: ClipboardCheck,
    },
    {
        title: 'Materiales',
        href: materiales(),
        icon: ClipboardCheck,
    },
    ...(user.role !== 'coordinator'
        ? [
              {
                  title: 'Usuarios',
                  href: users(),
                  icon: CalendarDays,
              },
          ]
        : []),
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e
];

const footerNavItems: NavItem[] = [
    {
        title: 'Repository',
        href: 'https://github.com/laravel/vue-starter-kit',
        icon: FolderGit2,
    },
    {
        title: 'Documentation',
        href: 'https://laravel.com/docs/starter-kits#vue',
        icon: BookOpen,
    },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
