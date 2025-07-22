<script setup lang="ts">
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarMenu, SidebarMenuButton, SidebarMenuItem, SidebarGroup, SidebarGroupLabel } from '@/components/ui/sidebar';
import { type NavItem } from '@/types';
import { Link } from '@inertiajs/vue3';
import { BookOpen, Folder, LayoutGrid, Users, Package, Gavel, ShoppingCart, Coins, Shield, Tag } from 'lucide-vue-next';
import AppLogo from './AppLogo.vue';
import { usePage } from '@inertiajs/vue3';

const mainNavItems: NavItem[] = [

];

const footerNavItems: NavItem[] = [
    {
        title: 'Configuración',
        href: '/settings/profile',
        icon: Shield,
    },
];

const page = usePage();
const user = page.props.auth.user;

const adminNavItems: NavItem[] = [
{
        title: 'Dashboard',
        href: '/admin/dashboard',
        icon: LayoutGrid,
    },
    {
        title: 'Roles',
        href: '/admin/roles',
        icon: Shield,
    },
    {
        title: 'Permisos',
        href: '/admin/permissions',
        icon: BookOpen,
    },
    {
        title: 'Usuarios (admin)',
        href: '/admin/users',
        icon: Users,
    },
    {
        title: 'Subastas',
        href: '/admin/subastas',
        icon: Gavel,
    },

    {
        title: 'Usuarios',
        href: '/admin/usuarios',
        icon: Users,
    },
    {
        title: 'Productos',
        href: '/admin/productos',
        icon: Package,
    },
    {
        title: 'Categorías',
        href: '/admin/categories',
        icon: Tag,
    },
    {
        title: 'Etiquetas',
        href: '/admin/tags',
        icon: Tag,
    },
    {
        title: 'Ventas',
        href: '/admin/ventas',
        icon: ShoppingCart,
    },
    {
        title: 'Transacciones MiCoins',
        href: '/admin/micoins',
        icon: Coins,
    },
];



// Rutas de configuración
const settingsNavItems: NavItem[] = [
    {
        title: 'Perfil',
        href: '/settings/profile',
        icon: Users,
    },
    {
        title: 'Contraseña',
        href: '/settings/password',
        icon: Shield,
    },
    {
        title: 'Apariencia',
        href: '/settings/appearance',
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
                        <Link :href="route('admin.dashboard')">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
            <template v-if="user && user.roles && user.roles.includes('admin')">
                <SidebarGroup class="px-3 py-0 mt-6">
                    <SidebarGroupLabel class="text-sm font-semibold text-muted-foreground mb-3">Administración</SidebarGroupLabel>
                    <SidebarMenu>
                        <SidebarMenuItem v-for="item in adminNavItems" :key="item.title">
                            <SidebarMenuButton as-child :tooltip="item.title" class="h-10">
                                <Link :href="item.href">
                                    <component :is="item.icon" class="w-5 h-5" />
                                    <span class="text-sm">{{ item.title }}</span>
                                </Link>
                            </SidebarMenuButton>
                        </SidebarMenuItem>
                    </SidebarMenu>
                </SidebarGroup>
            </template>
            <SidebarGroup class="px-3 py-0 mt-6">
                <SidebarGroupLabel class="text-sm font-semibold text-muted-foreground mb-3">Configuración</SidebarGroupLabel>
                <SidebarMenu>
                    <SidebarMenuItem v-for="item in settingsNavItems" :key="item.title">
                        <SidebarMenuButton as-child :tooltip="item.title" class="h-10">
                            <Link :href="item.href">
                                <component :is="item.icon" class="w-5 h-5" />
                                <span class="text-sm">{{ item.title }}</span>
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarGroup>
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
