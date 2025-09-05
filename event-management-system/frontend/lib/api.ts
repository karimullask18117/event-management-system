export const apiBase = process.env.NEXT_PUBLIC_API_BASE || 'http://localhost:8000/api';

export async function fetcher(url: string){
    const res = await fetch(url);
    if (!res.ok) throw new Error('API error');
    return res.json();
}
