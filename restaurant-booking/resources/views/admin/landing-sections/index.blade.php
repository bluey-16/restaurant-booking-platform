<x-admin-layout>
    <x-slot name="header">Landing Page Sections</x-slot>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" x-data="sectionManager()">
        <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <div>
                <h2 class="text-lg font-semibold text-gray-800">Homepage Layout Builder</h2>
                <p class="text-sm text-gray-500 mt-1">Drag and drop to reorder sections. Toggle visibility with the
                    switch.</p>
            </div>
            <div>
                <button @click="saveChanges" :disabled="isSaving"
                    class="bg-ethio-maroon text-white font-semibold px-4 py-2 rounded-lg hover:bg-opacity-90 transition shadow flex items-center gap-2 disabled:opacity-50">
                    <span x-show="!isSaving">Save Layout</span>
                    <span x-show="isSaving">Saving...</span>
                </button>
            </div>
        </div>

        <div class="p-6">
            <!-- Alert -->
            <div x-show="message" x-transition
                class="mb-6 p-4 rounded-lg bg-green-50 text-green-800 border border-green-200 text-sm flex items-center gap-2"
                x-cloak>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span x-text="message"></span>
            </div>

            <div class="space-y-3" id="sections-container">
                <template x-for="(section, index) in sections" :key="section.id">
                    <div class="section-item bg-white border border-gray-200 rounded-lg p-4 flex items-center justify-between shadow-sm cursor-move hover:border-ethio-gold transition"
                        :data-id="section.id">
                        <div class="flex items-center gap-4">
                            <div class="text-gray-400 cursor-move">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 8h16M4 16h16" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-medium text-gray-800" x-text="section.name"></h3>
                                <p class="text-xs text-gray-400 font-mono mt-0.5" x-text="section.key"></p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-xs font-medium"
                                :class="section.is_active ? 'text-green-600' : 'text-gray-400'"
                                x-text="section.is_active ? 'Visible' : 'Hidden'"></span>

                            <!-- Toggle switch -->
                            <button type="button" @click="section.is_active = !section.is_active"
                                class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-ethio-gold focus:ring-offset-2"
                                :class="section.is_active ? 'bg-ethio-green' : 'bg-gray-200'">
                                <span
                                    class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"
                                    :class="section.is_active ? 'translate-x-5' : 'translate-x-0'"></span>
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- We need SortableJS for drag and drop -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>

    <script>
        function sectionManager() {
            return {
                sections: @json($sections),
                isSaving: false,
                message: '',
                sortable: null,

                init() {
                    const el = document.getElementById('sections-container');
                    this.sortable = Sortable.create(el, {
                        animation: 150,
                        ghostClass: 'bg-gray-50',
                        onEnd: (evt) => {
                            // Update the internal array order to match the new DOM order
                            const itemEl = evt.item;
                            const id = parseInt(itemEl.dataset.id);

                            // Rebuild array based on DOM
                            const newOrder = [];
                            document.querySelectorAll('.section-item').forEach((row) => {
                                const rowId = parseInt(row.dataset.id);
                                const section = this.sections.find(s => s.id === rowId);
                                if (section) {
                                    newOrder.push(section);
                                }
                            });
                            this.sections = newOrder;
                        },
                    });
                },

                async saveChanges() {
                    this.isSaving = true;
                    this.message = '';

                    // Prepare data, updating sort_order sequentially
                    const payload = this.sections.map((sec, index) => ({
                        id: sec.id,
                        sort_order: (index + 1) * 10,
                        is_active: sec.is_active
                    }));

                    try {
                        const response = await fetch('{{ route("admin.landing-sections.update") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({ sections: payload })
                        });

                        const data = await response.json();
                        if (data.success) {
                            this.message = data.message;
                            setTimeout(() => { this.message = ''; }, 3000);
                        }
                    } catch (error) {
                        alert('Error saving layout.');
                    } finally {
                        this.isSaving = false;
                    }
                }
            }
        }
    </script>
</x-admin-layout>