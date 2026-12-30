export interface Brand {
    id: number;
    name: string;
    slug: string;
    logo_path: string | null;
    created_at: string;
}

export interface BrandFormData {
    name: string;
    slug: string;
    logo: File | null;
}
