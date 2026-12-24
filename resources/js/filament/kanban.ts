/**
 * Skrip kecil untuk panel admin: menyediakan SortableJS bagi papan Kanban prospek.
 * Dimuat sekali (mode SPA); komponen Alpine menunggu event `arus:sortable` bila perlu.
 */
import Sortable from 'sortablejs';

declare global {
    interface Window {
        ArusSortable?: typeof Sortable;
    }
}

window.ArusSortable = Sortable;
window.dispatchEvent(new Event('arus:sortable'));
