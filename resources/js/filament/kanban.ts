/**
 * Skrip kecil untuk panel admin: menyediakan SortableJS bagi papan Kanban prospek.
 * Dimuat sekali (mode SPA); komponen Alpine menunggu event `saka:sortable` bila perlu.
 */
import Sortable from 'sortablejs';

declare global {
    interface Window {
        SakaSortable?: typeof Sortable;
    }
}

window.SakaSortable = Sortable;
window.dispatchEvent(new Event('saka:sortable'));
