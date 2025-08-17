import type { LucideIcon } from 'lucide-vue-next';
import type { Config } from 'ziggy-js';
import '@inertiajs/core'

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

export interface SharedData extends PageProps{
    name: string;
    quote: { message: string; author: string };
    auth: Auth;
}

export type AppPageProps<T extends Record<string, unknown> = Record<string, unknown>> = T & {
    name: string;
    quote: { message: string; author: string };
    auth: Auth;
    ziggy: Config & { location: string };
    sidebarOpen: boolean;
};

export interface User {
    id: number;
    name: string;
    email: string;
    avatar?: string;
    email_verified_at: string | null;
    created_at: string;
    updated_at: string;
}

export type BreadcrumbItemType = BreadcrumbItem;

export type Category = {
    id:number;
    name:string;
    description:string|null;
    active:boolean;
}

export type Product = {
    id: number;
    name: string;
    description: string|null;
    price: number;
    stock: number;
    category?: Category|null; 
    category_id?: number|null;
    active: boolean
    created_at: string;
    updated_at: string;
}

export type Customer = {
    id: number;
    name: string;
    phone: string;
    document_type: string;
    document_number: string;
    active: boolean
    created_at: string;
    updated_at: string;
}

export type Sale = {
    id: number;
    customer: Customer;
    date: Date;
    total: number;
    items: SaleItem[];
    notes?: string | null;
}

export type SaleItem = {
    id: number;
    product: Product;
    quantity: number;
    unit_price: number;
    total: number;
}

declare module '@inertiajs/core' {
  interface PageProps {
    flash?: {
      success?: string | null
      error?: string | null
    }
    name?: string
    quote?: { message: string; author: string }
    auth?: { user: unknown } // tipa tu User si lo tienes
    ziggy?: unknown          // o el tipo de Ziggy si lo tienes
    sidebarOpen?: boolean
  }
}
