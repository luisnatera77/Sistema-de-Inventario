<!-- Modal Rápido para Crear Categoría -->
<div id="quickCategoryModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-900">
                <i class="fas fa-plus-circle text-green-500 mr-2"></i>Nueva Categoría
            </h3>
            <button type="button" onclick="closeQuickCategoryModal()" 
                    class="text-gray-400 hover:text-gray-600 transition">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <div class="mb-4">
            <label for="quickCategoryName" class="block text-sm font-medium text-gray-700 mb-1">
                Nombre de la Categoría <span class="text-red-500">*</span>
            </label>
            <input type="text" 
                   id="quickCategoryName" 
                   required
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary transition"
                   placeholder="Ej: Electrónicos, Alimentos, etc.">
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
        
        <div id="quickCategoryLoading" class="hidden mb-4 text-center">
            <i class="fas fa-spinner fa-spin text-primary mr-2"></i>
            <span class="text-sm text-gray-600">Creando categoría...</span>
        </div>
        
        <div class="flex justify-end space-x-3">
            <button type="button" 
                    onclick="closeQuickCategoryModal()"
                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                Cancelar
            </button>
            <button type="button" 
                    onclick="saveQuickCategory()"
                    id="quickCategorySubmitBtn"
                    class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                <i class="fas fa-save mr-2"></i> Guardar Categoría
            </button>
        </div>
    </div>
</div>

<script>
// Abrir modal
function openQuickCategoryModal() {
    document.getElementById('quickCategoryModal').classList.remove('hidden');
    document.getElementById('quickCategoryName').value = '';
    document.getElementById('quickCategoryDescription').value = '';
    document.getElementById('quickCategoryError').classList.add('hidden');
    document.getElementById('quickCategoryLoading').classList.add('hidden');
    document.getElementById('quickCategorySubmitBtn').disabled = false;
    document.getElementById('quickCategoryName').focus();
}

// Cerrar modal
function closeQuickCategoryModal() {
    document.getElementById('quickCategoryModal').classList.add('hidden');
}

// Guardar categoría usando route() de Laravel
async function saveQuickCategory() {
    const name = document.getElementById('quickCategoryName').value.trim();
    const description = document.getElementById('quickCategoryDescription').value.trim();
    const errorElement = document.getElementById('quickCategoryError');
    const loadingElement = document.getElementById('quickCategoryLoading');
    const submitBtn = document.getElementById('quickCategorySubmitBtn');
    
    if (!name) {
        errorElement.textContent = 'El nombre de la categoría es requerido';
        errorElement.classList.remove('hidden');
        return;
    }
    
    errorElement.classList.add('hidden');
    loadingElement.classList.remove('hidden');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Guardando...';
    
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    try {
        // USANDO route() DE LARAVEL
        const response = await fetch('{{ route("categories.store") }}', {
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
            const select = document.getElementById('category_id');
            const option = new Option(data.category.name, data.category.id, true, true);
            select.add(option);
            select.value = data.category.id;
            
            closeQuickCategoryModal();
            alert('✅ Categoría creada: ' + data.category.name);
        } else {
            let errorMsg = data.message || 'Error al crear la categoría';
            if (data.errors) {
                const errors = [];
                for (let field in data.errors) {
                    errors.push(data.errors[field].join(', '));
                }
                errorMsg = errors.join(' | ');
            }
            errorElement.textContent = errorMsg;
            errorElement.classList.remove('hidden');
        }
    } catch (error) {
        console.error('Error:', error);
        errorElement.textContent = 'Error de conexión al crear la categoría';
        errorElement.classList.remove('hidden');
    } finally {
        loadingElement.classList.add('hidden');
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-save mr-2"></i> Guardar Categoría';
    }
}

// Cerrar con ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeQuickCategoryModal();
    }
});
</script>