<x-app-layout>

    <div x-data="categoriesPage()">
        <!-- Header Block -->
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-extrabold tracking-tight text-white Outfit">Categories</h1>
                <p class="text-slate-400 mt-1 text-sm">Create, manage, and label categories to group objectives.</p>
            </div>
            <div>
                <button @click="openCreateModal()" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl transition text-sm flex items-center gap-2 shadow-lg shadow-blue-500/20">
                    <i class="fa-solid fa-plus text-xs"></i>
                    Create Category
                </button>
            </div>
        </div>

        <!-- Categories Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @if($categories->isEmpty())
            <div class="col-span-full text-center py-12 text-slate-500 bg-slate-900/10 border border-slate-800/40 rounded-2xl">
                <i class="fa-regular fa-folder text-4xl mb-3 text-slate-700 block"></i>
                <p class="text-sm">No custom categories found. Add one to sort tasks!</p>
            </div>
        @else
            @foreach($categories as $category)
                <div class="glass-card overflow-hidden relative flex flex-col justify-between">
                    <!-- Color banner indicator -->
                    <div class="h-2 w-full" style="background-color: {{ $category->color }}"></div>
                    
                    <div class="p-6">
                        <div class="flex items-center gap-3">
                            <span class="p-3.5 rounded-2xl flex items-center justify-center text-xl shadow-inner border" style="background-color: {{ $category->color }}15; color: {{ $category->color }}; border-color: {{ $category->color }}25">
                                <i class="{{ $category->icon ?? 'fa-solid fa-folder' }}"></i>
                            </span>
                            <div>
                                <h3 class="text-lg font-bold text-white leading-tight Outfit">{{ $category->name }}</h3>
                                <span class="text-[10px] uppercase font-bold text-slate-500 tracking-wider">Category Tag</span>
                            </div>
                        </div>

                        <!-- Stats count -->
                        <div class="mt-6 flex items-center justify-between text-xs text-slate-400 border-t border-slate-800/80 pt-4">
                            <span>Pending Objectives:</span>
                            <span class="font-bold text-slate-200 bg-slate-900 border border-slate-800 px-2.5 py-0.5 rounded-lg">
                                {{ $category->tasks_count }}
                            </span>
                        </div>
                    </div>

                    <!-- Actions Footer -->
                    <div class="px-6 py-4 bg-slate-900/45 border-t border-slate-800/40 flex items-center justify-end gap-2">
                        <button @click="openEditModal({{ json_encode($category) }})" class="p-2 text-slate-400 hover:text-white transition" title="Edit Category">
                            <i class="fa-solid fa-pen-to-square text-xs"></i>
                        </button>
                        <form method="POST" action="{{ route('categories.destroy', $category->id) }}" class="m-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 text-slate-400 hover:text-rose-400 transition" title="Delete Category" onclick="return confirm('Purge this category? Re-assigned tasks will lose tags.')">
                                <i class="fa-regular fa-trash-can text-xs"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        @endif

        <!-- CREATE CATEGORY MODAL -->
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm" x-show="createModalOpen" style="display: none;" x-cloak>
            <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 max-w-md w-full shadow-2xl transition-all" @click.away="createModalOpen = false">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold Outfit text-white">Create Category</h3>
                    <button type="button" @click="createModalOpen = false" class="text-slate-400 hover:text-slate-100">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>

                <form method="POST" action="{{ route('categories.store') }}" class="space-y-4 m-0">
                    @csrf
                    <!-- Name -->
                    <div class="flex flex-col">
                        <label for="create_name" class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Category Name</label>
                        <input type="text" id="create_name" name="name" required placeholder="e.g. Work, Fitness, Finances" class="glass-input text-sm">
                    </div>

                    <!-- Color selection -->
                    <div class="flex flex-col">
                        <label class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Theme Color</label>
                        <div class="flex items-center gap-3">
                            <input type="color" name="color" x-model="selectedColor" class="h-10 w-12 rounded-lg bg-slate-900 border border-slate-700/50 cursor-pointer p-0.5">
                            <div class="grid grid-cols-5 gap-1.5">
                                <template x-for="c in swatches" :key="c">
                                    <button type="button" @click="selectedColor = c" :style="'background-color: ' + c" class="h-6 w-6 rounded-full border border-slate-950 hover:scale-110 active:scale-95 transition"></button>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Icon selector -->
                    <div class="flex flex-col">
                        <label for="create_icon" class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Icon style (FontAwesome Class)</label>
                        <select id="create_icon" name="icon" class="glass-input text-sm">
                            <option value="fa-solid fa-briefcase">Briefcase (Work)</option>
                            <option value="fa-solid fa-house-chimney">House (Home)</option>
                            <option value="fa-solid fa-dumbbell">Dumbbell (Health)</option>
                            <option value="fa-solid fa-credit-card">Credit Card (Finance)</option>
                            <option value="fa-solid fa-graduation-cap">Cap (Education)</option>
                            <option value="fa-solid fa-heart-pulse">Heart (Life)</option>
                            <option value="fa-solid fa-umbrella-beach">Umbrella (Vacation)</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl transition text-sm shadow-lg shadow-blue-500/20">
                        Create Category Banner
                    </button>
                </form>
            </div>
        </div>

        <!-- EDIT CATEGORY MODAL -->
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm" x-show="editModalOpen" style="display: none;" x-cloak>
            <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 max-w-md w-full shadow-2xl transition-all" @click.away="editModalOpen = false">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold Outfit text-white">Edit Category</h3>
                    <button type="button" @click="editModalOpen = false" class="text-slate-400 hover:text-slate-100">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>

                <form method="POST" :action="editActionUrl" class="space-y-4 m-0">
                    @csrf
                    @method('PUT')
                    
                    <!-- Name -->
                    <div class="flex flex-col">
                        <label for="edit_name" class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Category Name</label>
                        <input type="text" id="edit_name" name="name" x-model="editData.name" required class="glass-input text-sm">
                    </div>

                    <!-- Color selection -->
                    <div class="flex flex-col">
                        <label class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Theme Color</label>
                        <div class="flex items-center gap-3">
                            <input type="color" name="color" x-model="editData.color" class="h-10 w-12 rounded-lg bg-slate-900 border border-slate-700/50 cursor-pointer p-0.5">
                            <div class="grid grid-cols-5 gap-1.5">
                                <template x-for="c in swatches" :key="c">
                                    <button type="button" @click="editData.color = c" :style="'background-color: ' + c" class="h-6 w-6 rounded-full border border-slate-950 hover:scale-110 active:scale-95 transition"></button>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Icon selector -->
                    <div class="flex flex-col">
                        <label for="edit_icon" class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Icon style (FontAwesome Class)</label>
                        <select id="edit_icon" name="icon" x-model="editData.icon" class="glass-input text-sm">
                            <option value="fa-solid fa-briefcase">Briefcase (Work)</option>
                            <option value="fa-solid fa-house-chimney">House (Home)</option>
                            <option value="fa-solid fa-dumbbell">Dumbbell (Health)</option>
                            <option value="fa-solid fa-credit-card">Credit Card (Finance)</option>
                            <option value="fa-solid fa-graduation-cap">Cap (Education)</option>
                            <option value="fa-solid fa-heart-pulse">Heart (Life)</option>
                            <option value="fa-solid fa-umbrella-beach">Umbrella (Vacation)</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl transition text-sm shadow-lg shadow-blue-500/20">
                        Update Category Parameters
                    </button>
                </form>
            </div>
        </div>

    </div>

    </div>

    <!-- Alpine category controls -->
    <script>
        function categoriesPage() {
            return {
                createModalOpen: false,
                editModalOpen: false,
                selectedColor: '#3B82F6',
                editActionUrl: '',
                editData: {
                    id: null,
                    name: '',
                    color: '#3B82F6',
                    icon: 'fa-solid fa-briefcase'
                },
                swatches: [
                    '#3B82F6', // Blue
                    '#10B981', // Emerald
                    '#F59E0B', // Amber
                    '#EF4444', // Rose
                    '#8B5CF6', // Purple
                ],
                openCreateModal() {
                    this.selectedColor = '#3B82F6';
                    this.createModalOpen = true;
                },
                openEditModal(category) {
                    this.editData = { ...category };
                    this.editActionUrl = `/categories/${category.id || category._id}`;
                    this.editModalOpen = true;
                }
            };
        }
    </script>

</x-app-layout>
