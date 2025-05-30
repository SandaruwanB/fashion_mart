import type { PageProps } from '@inertiajs/core';
import type { LucideIcon } from 'lucide-vue-next';

export interface Auth {
    user: User;
}

export interface BreadcrumbItem {
    title: string;
    href: string;
}

export interface NavItem {
    title: string;
    href: string;
    icon?: LucideIcon;
    isActive?: boolean;
}

export interface SharedData extends PageProps {
    name: string;
    quote: { message: string; author: string };
    auth: Auth;
}

export interface User {
    id: number;
    name: string;
    email: string;
    avatar?: string;
    email_verified_at: string | null;
    image : string | null,
    role : {
        id : number,
        name : string
    },
    created_at: string;
    updated_at: string;
}

export interface CartItem {
  id: number;
  name: string;
  qty: number;
  price: number;
  image: string | null | undefined;
}

export type BreadcrumbItemType = BreadcrumbItem;
