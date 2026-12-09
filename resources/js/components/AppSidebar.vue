<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    BookCopy,
    BookOpen,
    Clock,
    DoorOpen,
    FolderGit2,
    GraduationCap,
    LayoutGrid,
    ListTodo,
    Package,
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
        href: dashboard(),
        icon: LayoutGrid,
    },
    {
        title: 'Cursos',
        href: cursos(),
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
    },
    {
        title: 'Aulas',
        href: aulas(),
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
