<!-- Modal Rápido para Crear Categoría -->
<div id="quickCategoryModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-900">
                <i class="fas fa-plus-circle text-green-500 mr-2"></i>Nueva Categoría Rápida
            </h3>
            <button onclick="closeQuickCategoryModal()" 
                    class="text-gray-400 hover:text-gray-600 transition">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <form id="quickCategoryForm" onsubmit="saveQuickCategory(event)">
            @csrf
            <div class="mb-4">
                <label for="quickCategoryName" class="block text-sm font-medium text-gray-700 mb-1">
                    Nombre de la Categoría <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-tag text-gray-400"></i>
                    </div>
                    <input type="text" 
                           id="quickCategoryName" 
                           required
                           class="pl-10 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary transition"
                           placeholder="Ej: Electrónicos, Alimentos, etc.">
                </div>
                <p id="quickCategoryError" class="text-red-500 text-xs mt-1 hidden"></p>
            </div>
            
            <div class="mb-4">
                <label for="quickCategoryDescription" class="block text-sm font-medium text-gray-700 mb-1">
                    Descripción
                </label>
                <textarea id="quickCategoryDescription" 
                          rows="2"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary transition"
                          placeholder="Descripción opcional de la categoría"></textarea>
            </div>
            
            <!-- Indicador de carga -->
            <div id="quickCategoryLoading" class="hidden mb-4">
                <div class="flex items-center justify-center space-x-2 text-primary">
                    <i class="fas fa-spinner fa-spin"></i>
                    <span class="text-sm">Creando categoría...</span>
                </div>
            </div>
            
            <div class="flex justify-end space-x-3">
                <button type="button" 
                        onclick="closeQuickCategoryModal()"
                        class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                    Cancelar
                </button>
                <button type="submit" 
                        id="quickCategorySubmitBtn"
                        class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                    <i class="fas fa-save mr-2"></i> Guardar Categoría
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Función para abrir el modal
function openQuickCategoryModal() {
    document.getElementById('quickCategoryModal').classList.remove('hidden');
    document.getElementById('quickCategoryName').focus();
    // Limpiar campos
    document.getElementById('quickCategoryName').value = '';
    document.getElementById('quickCategoryDescription').value = '';
    document.getElementById('quickCategoryError').classList.add('hidden');
    document.getElementById('quickCategoryLoading').classList.add('hidden');
    document.getElementById('quickCategorySubmitBtn').disabled = false;
}

// Función para cerrar el modal
function closeQuickCategoryModal() {
    document.getElementById('quickCategoryModal').classList.add('hidden');
}

// Función para guardar categoría
async function saveQuickCategory(event) {
    event.preventDefault();
    
    const name = document.getElementById('quickCategoryName').value.trim();
    const description = document.getElementById('quickCategoryDescription').value.trim();
    const errorElement = document.getElementById('quickCategoryError');
    const loadingElement = document.getElementById('quickCategoryLoading');
    const submitBtn = document.getElementById('quickCategorySubmitBtn');
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    // Validar nombre
    if (!name) {
        errorElement.textContent = 'El nombre de la categoría es requerido';
        errorElement.classList.remove('hidden');
        return;
    }
    
    // Ocultar errores anteriores
    errorElement.classList.add('hidden');
    
    // Mostrar loading
    loadingElement.classList.remove('hidden');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Guardando...';
    
    try {
        const response = await fetch('/admin/categories', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token
            },
            body: JSON.stringify({
                name: name,
                description: description
            })
        });
        
        const data = await response.json();
        
        if (response.ok && data.success) {
            // Agregar nueva categoría al select
            const select = document.getElementById('category_id');
            const option = new Option(data.category.name, data.category.id, true, true);
            select.add(option);
            
            // Cerrar modal
            closeQuickCategoryModal();
            
            // Mostrar notificación de éxito
            showNotification('Categoría creada exitosamente', 'success');
            
        } else {
            // Mostrar error
            const errorMsg = data.message || 'Error al crear la categoría';
            errorElement.textContent = errorMsg;
            errorElement.classList.remove('hidden');
        }
    } catch (error) {
        console.error('Error:', error);
        
        // Intentar con form data tradicional si JSON falla
        try {
            const formData = new FormData();
            formData.append('name', name);
            formData.append('description', description);
            formData.append('_token', token);
            
            const response = await fetch('/admin/categories', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: formData
            });
            
            const data = await response.json();
            
            if (response.ok && data.success) {
                const select = document.getElementById('category_id');
                const option = new Option(data.category.name, data.category.id, true, true);
                select.add(option);
                closeQuickCategoryModal();
                showNotification('Categoría creada exitosamente', 'success');
            } else {
                errorElement.textContent = 'Error de conexión. Intente nuevamente.';
                errorElement.classList.remove('hidden');
            }
        } catch (formError) {
            errorElement.textContent = 'Error de conexión al crear la categoría';
            errorElement.classList.remove('hidden');
        }
    } finally {
        // Ocultar loading
        loadingElement.classList.add('hidden');
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-save mr-2"></i> Guardar Categoría';
    }
}

// Función para mostrar notificación
function showNotification(message, type = 'success') {
    // Crear elemento de notificación
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 px-6 py-3 rounded-lg shadow-lg text-white transition-all transform ${
        type === 'success' ? 'bg-green-500' : 'bg-red-500'
    }`;
    notification.style.transform = 'translateX(100%)';
    notification.innerHTML = `
        <div class="flex items-center">
            <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-2"></i>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Animar entrada
    setTimeout(() => {
        notification.style.transform = 'translateX(0)';
    }, 100);
    
    // Remover después de 3 segundos
    setTimeout(() => {
        notification.style.transform = 'translateX(100%)';
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}

// Cerrar modal al hacer clic fuera
document.getElementById('quickCategoryModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeQuickCategoryModal();
    }
});

// Cerrar modal con tecla ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modal = document.getElementById('quickCategoryModal');
        if (!modal.classList.contains('hidden')) {
            closeQuickCategoryModal();
        }
    }
});

// Prevenir envío del formulario principal al presionar Enter en el modal
document.getElementById('quickCategoryName').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        saveQuickCategory(e);
    }
});
</script>