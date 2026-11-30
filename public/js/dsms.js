document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('adminSidebar');
    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', () => sidebar.classList.toggle('show'));
    }

    const deleteModal = document.getElementById('confirmDeleteModal');
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', (event) => {
            const button = event.relatedTarget;
            const actionUrl = button.getAttribute('data-action');
            const itemName = button.getAttribute('data-name') || 'this record';
            const form = deleteModal.querySelector('#confirmDeleteForm');
            const nameTarget = deleteModal.querySelector('#deleteItemName');
            if (form) form.setAttribute('action', actionUrl);
            if (nameTarget) nameTarget.textContent = itemName;
        });
    }
});
