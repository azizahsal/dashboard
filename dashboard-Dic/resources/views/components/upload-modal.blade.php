<!-- Upload Modal -->
<div id="uploadModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-2xl w-full max-w-lg mx-4 transform transition-all">
        
        {{-- Header --}}
        <div class="flex items-center justify-between p-5 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-xl font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                </svg>
                Upload Excel
            </h3>
            <button onclick="closeUploadModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Body --}}
        <form id="uploadForm" action="{{ route('import.upload') }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            
            {{-- Select Table --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">
                    Pilih Tabel Target
                </label>
                <select name="table" id="tableSelect" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 dark:bg-slate-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Pilih Tabel --</option>
                    <option value="tb_budget">Budget</option>
                    <option value="tb_sales">Sales</option>
                    <option value="tb_remain">Remain (Orders)</option>
                    <option value="tb_production">Production</option>
                    <option value="tb_inventory">Inventory</option>
                    <option value="tb_daily">Daily</option>
                </select>
            </div>

            {{-- File Upload --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">
                    Pilih File Excel
                </label>
                <div class="flex items-center justify-center w-full">
                    <label for="fileInput" class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 dark:hover:bg-slate-700 dark:bg-slate-800 hover:bg-gray-100 dark:border-gray-600">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <svg class="w-10 h-10 mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                            </svg>
                            <p class="mb-2 text-sm text-gray-500 dark:text-gray-400">
                                <span class="font-semibold">Click to upload</span> or drag and drop
                            </p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">XLSX or XLS (MAX. 50MB)</p>
                        </div>
                        <input id="fileInput" name="file" type="file" accept=".xlsx,.xls" required class="hidden" onchange="displayFileName(this)"/>
                    </label>
                </div>
                <p id="fileName" class="mt-2 text-sm text-gray-600 dark:text-gray-400"></p>
            </div>

            {{-- Progress Bar (Hidden initially) --}}
            <div id="progressBar" class="mb-4 hidden">
                <div class="w-full bg-gray-200 rounded-full h-2.5 dark:bg-gray-700">
                    <div id="progressBarFill" class="bg-blue-600 h-2.5 rounded-full transition-all duration-300" style="width: 0%"></div>
                </div>
                <p id="progressText" class="text-sm text-gray-600 dark:text-gray-400 mt-2 text-center">Uploading...</p>
            </div>

            {{-- Buttons --}}
            <div class="flex gap-3">
                <button type="button" onclick="closeUploadModal()" class="flex-1 px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                    Cancel
                </button>
                <button type="submit" id="uploadBtn" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                    </svg>
                    Upload
                </button>
            </div>
        </form>

        {{-- Import All Option --}}
        <div class="border-t border-gray-200 dark:border-gray-700 p-5">
            <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">Atau import semua sheet sekaligus:</p>
            <form action="{{ route('import.all') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="flex gap-3">
                    <input type="file" name="file" accept=".xlsx,.xls" required class="flex-1 text-sm text-gray-600 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"/>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition text-sm">
                        Import All
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Open Upload Modal
function openUploadModal() {
    document.getElementById('uploadModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

// Close Upload Modal
function closeUploadModal() {
    document.getElementById('uploadModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
    document.getElementById('uploadForm').reset();
    document.getElementById('fileName').textContent = '';
    document.getElementById('progressBar').classList.add('hidden');
}

// Display Selected File Name
function displayFileName(input) {
    const fileName = input.files[0]?.name;
    if (fileName) {
        document.getElementById('fileName').textContent = '📄 ' + fileName;
    }
}

// Handle Form Submit with Progress
document.getElementById('uploadForm')?.addEventListener('submit', function(e) {
    const uploadBtn = document.getElementById('uploadBtn');
    const progressBar = document.getElementById('progressBar');
    const progressFill = document.getElementById('progressBarFill');
    const progressText = document.getElementById('progressText');
    
    // Show progress bar
    progressBar.classList.remove('hidden');
    uploadBtn.disabled = true;
    uploadBtn.innerHTML = '<svg class="animate-spin h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Uploading...';
    
    // Simulate progress (karena Laravel tidak bisa real-time progress tanpa additional package)
    let progress = 0;
    const interval = setInterval(() => {
        progress += 5;
        if (progress <= 90) {
            progressFill.style.width = progress + '%';
            progressText.textContent = `Uploading... ${progress}%`;
        }
    }, 200);
    
    // Clear interval after 10 seconds (adjust based on your needs)
    setTimeout(() => {
        clearInterval(interval);
        progressFill.style.width = '100%';
        progressText.textContent = 'Processing...';
    }, 4000);
});

// Close modal on outside click
document.getElementById('uploadModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeUploadModal();
    }
});

// Close modal on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeUploadModal();
    }
});
</script>