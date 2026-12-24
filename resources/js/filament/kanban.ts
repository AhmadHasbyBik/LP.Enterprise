/**
 * Skrip kecil untuk panel admin: menyediakan SortableJS bagi papan Kanban prospek.
 * Dimuat sekali (mode SPA); komponen Alpine menunggu event `rangka:sortable` bila perlu.
 */
import Sortable from 'sortablejs';

declare global {
    interface Window {
        RangkaSortable?: typeof Sortable;
    }
}

window.RangkaSortable = Sortable;
window.dispatchEvent(new Event('rangka:sortable'));
