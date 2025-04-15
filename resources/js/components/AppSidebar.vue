<script setup lang="ts">
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import { type NavItem } from '@/types';
import { Link } from '@inertiajs/vue3';
import { Users, LayoutGrid, ChartBarStacked, ShoppingBasket, PanelTopClose, MessageSquareText, Radio, Images, Lightbulb  } from 'lucide-vue-next';
import AppLogo from './AppLogo.vue';

const mainNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: '/admin/dashboard',
        icon: LayoutGrid,
    },{
        title : 'Home Slider',
        href : '/admin/slider',
        icon : Images
    },{
        title : 'Users',
        href : '/admin/users',
        icon: Users
    },{
        title : 'Products',
        href : '/admin/products',
        icon : ShoppingBasket
    },{
        title : 'Product Categories',
        href : "/admin/product/category",
        icon : ChartBarStacked
    },{
        title : 'Sales',
        href : '/admin/sales',
        icon : PanelTopClose
    },{
        title : 'Testimonials',
        href : '/admin/testimonials',
        icon : Lightbulb
    },{
        title : 'Contact Messages',
        href : '/admin/contacts',
        icon : MessageSquareText
    }, {
        title : 'User Reqests',
        href : '/admin/requests',
        icon : Radio
    }
];

</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="route('dashboard')">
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
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
