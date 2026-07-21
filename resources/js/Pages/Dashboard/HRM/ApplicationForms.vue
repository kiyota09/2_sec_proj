<template>
  <AuthenticatedLayout>
    <div class="flex min-h-screen bg-gradient-to-br from-slate-100 via-slate-50 to-blue-50">
      
      <Hrsidebar />

      <div class="flex-1 p-8 text-slate-900 font-sans min-w-0 relative">
        
        <!-- Subtle Background Pattern -->
        <div class="absolute inset-0 bg-grid-slate-100 [mask-image:linear-gradient(0deg,transparent,black,transparent)] pointer-events-none"></div>
        
        <!-- Professional Header -->
        <header class="mb-8 relative">
          <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div>
              <nav class="flex items-center gap-2 text-xs font-medium text-slate-500 mb-3">
                <Link :href="route('hrm.application-forms.index')" class="hover:text-slate-700 transition-colors flex items-center gap-1">
                  <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                  </svg>
                  Back to Forms
                </Link>
                <svg class="w-3 h-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="text-slate-800 font-semibold">Form Builder</span>
              </nav>
              <div class="flex items-center gap-4 flex-wrap">
                <input v-model="formData.name" type="text" placeholder="Application Form Name" 
                       class="text-3xl font-bold tracking-tight bg-transparent border-none outline-none placeholder-slate-400 text-slate-900 w-80 focus:ring-0" />
                <span :class="getStatusBadgeClass(formData.status)">
                  {{ formData.status === 'published' ? 'Published' : formData.status === 'draft' ? 'Draft' : 'Archived' }}
                </span>
              </div>
              <p class="text-sm text-slate-500 mt-1">Last modified: {{ formData.lastModified }}</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
              <!-- Show Unpublish & Edit button when form is published -->
              <button v-if="formData.status === 'published'" 
                      @click="showUnpublishConfirm = true" 
                      :disabled="saving"
                      class="flex items-center gap-2 px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-white rounded-xl text-sm font-semibold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-amber-500/25 disabled:opacity-50">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Unpublish & Edit
              </button>

              <button @click="saveDraft" :disabled="saving" 
                      class="flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-medium transition-all duration-200 shadow-sm hover:shadow-md disabled:opacity-50">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                </svg>
                {{ saving ? 'Saving...' : 'Save Draft' }}
              </button>
              
              <button v-if="formData.status !== 'published'" 
                      @click="publishApplicationForm" 
                      :disabled="saving" 
                      class="flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-500 hover:to-emerald-600 text-white rounded-xl text-sm font-semibold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-emerald-500/25 disabled:opacity-50">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                {{ saving ? 'Publishing...' : 'Publish' }}
              </button>
              
              <button @click="showPreview = true" 
                      class="flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-medium transition-all duration-200 shadow-sm hover:shadow-md">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                Preview
              </button>
              
              <div class="w-px h-8 bg-slate-200 mx-1"></div>
              
              <button @click="duplicateApplicationForm" class="p-2 hover:bg-slate-100 rounded-xl text-slate-400 hover:text-slate-700 transition-all duration-200" title="Duplicate">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                </svg>
              </button>
              
              <button @click="showDeleteConfirm = true" class="p-2 hover:bg-red-50 rounded-xl text-slate-400 hover:text-red-600 transition-all duration-200" title="Delete">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
              </button>
              
              <button @click="importApplicationForm" class="p-2 hover:bg-slate-100 rounded-xl text-slate-400 hover:text-slate-700 transition-all duration-200" title="Import">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                </svg>
              </button>
              
              <button @click="exportApplicationForm" class="p-2 hover:bg-slate-100 rounded-xl text-slate-400 hover:text-slate-700 transition-all duration-200" title="Export">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
              </button>
            </div>
          </div>
        </header>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 relative">
          
          <!-- LEFT: Form Structure Panel -->
          <aside class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/60 shadow-lg p-4 h-[calc(100vh-280px)] overflow-y-auto custom-scrollbar">
            <div class="flex items-center justify-between mb-4">
              <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Form Structure</h3>
              <button @click="addSection" class="p-1.5 hover:bg-blue-50 rounded-lg text-slate-400 hover:text-blue-600 transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
              </button>
            </div>
            
            <div class="space-y-1">
              <div v-for="(section, sIdx) in formData.sections" :key="section.id"
                   :class="['p-2.5 rounded-xl cursor-pointer transition-all duration-200 border group',
                     selectedSection?.id === section.id ? 'bg-blue-50 border-blue-200' : 'border-transparent hover:bg-slate-50 hover:border-slate-200']"
                   @click="selectSection(section)">
                <div class="flex items-center gap-2">
                  <span class="text-slate-400 cursor-grab group-hover:text-slate-600 transition-colors">☰</span>
                  <span class="text-xs font-medium text-slate-700 truncate flex-1">{{ section.name || 'Untitled Section' }}</span>
                  <span class="text-[10px] text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full">{{ section.fields.length }}</span>
                </div>
              </div>
              <div v-if="formData.sections.length === 0" class="text-center py-8 text-xs text-slate-400">
                No sections yet. Click + to add.
              </div>
            </div>
          </aside>

          <!-- CENTER: Form Canvas -->
          <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/60 shadow-lg p-6 h-[calc(100vh-280px)] overflow-y-auto custom-scrollbar">
            <div class="max-w-3xl mx-auto space-y-6">
              
              <div v-for="(section, sIdx) in formData.sections" :key="section.id"
                   :class="['bg-white border rounded-2xl overflow-hidden transition-all duration-300 shadow-sm hover:shadow-md',
                     selectedSection?.id === section.id ? 'border-blue-300 ring-2 ring-blue-500/20' : 'border-slate-200']"
                   @click.stop="selectSection(section)">
                
                <div class="px-5 py-3 border-b border-slate-100 flex items-center gap-3 bg-slate-50/50">
                  <span class="text-slate-400 cursor-grab">☰</span>
                  <input v-model="section.name" type="text" placeholder="Section Title" 
                         class="bg-transparent text-sm font-semibold text-slate-800 border-none outline-none flex-1 placeholder-slate-400 focus:ring-0" />
                  <button @click.stop="section.collapsed = !section.collapsed" class="p-1 hover:bg-slate-100 rounded-lg text-slate-400 hover:text-slate-700 transition-all duration-200">
                    <svg :class="['w-4 h-4 transition-transform duration-200', section.collapsed ? '' : 'rotate-180']" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                  </button>
                  <button @click.stop="duplicateSection(sIdx)" class="p-1 hover:bg-slate-100 rounded-lg text-slate-400 hover:text-blue-600 transition-all duration-200" title="Duplicate">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                    </svg>
                  </button>
                  <button @click.stop="removeSection(sIdx)" class="p-1 hover:bg-red-50 rounded-lg text-slate-400 hover:text-red-600 transition-all duration-200" title="Delete">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                  </button>
                </div>

                <div v-if="!section.collapsed" class="px-5 pt-3">
                  <input v-model="section.description" type="text" placeholder="Section description (optional)" 
                         class="w-full bg-transparent text-xs text-slate-500 border-none outline-none placeholder-slate-400 focus:ring-0" />
                </div>

                <!-- FIELDS GRID WITH DROP ZONE -->
                <div v-if="!section.collapsed" 
                     class="p-5 min-h-[100px] transition-all duration-200"
                     :class="dragOverSection?.id === section.id ? 'bg-blue-50/50 ring-2 ring-blue-300 ring-inset rounded-xl' : ''"
                     @dragover.prevent="onDragOver($event, section)"
                     @dragleave="onDragLeave($event, section)"
                     @drop.prevent="onDrop($event, section)">
                  
                  <div class="grid gap-3" :class="getGridClass(section.columns)">
                    
                    <div v-for="(field, fIdx) in section.fields" :key="field.id"
                         :class="['bg-white border rounded-xl p-4 cursor-pointer transition-all duration-200 group relative shadow-sm hover:shadow-md',
                           selectedField?.id === field.id ? 'border-blue-300 ring-2 ring-blue-500/20' : 'border-slate-200 hover:border-slate-300']"
                         :style="{ gridColumn: `span ${getGridSpan(field.width)} / span ${getGridSpan(field.width)}` }"
                         @click.stop="selectField(field, section)">
                      
                      <!-- Field Toolbar -->
                      <div v-if="selectedField?.id === field.id" 
                           class="absolute -top-3 right-2 flex items-center gap-0.5 bg-white border border-slate-200 rounded-xl px-1.5 py-1 shadow-lg z-10">
                        <button @click.stop="editField(field)" class="p-1 hover:bg-blue-50 rounded-lg text-slate-400 hover:text-blue-600 transition-all duration-200" title="Edit">
                          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                          </svg>
                        </button>
                        <button @click.stop="duplicateField(section, fIdx)" class="p-1 hover:bg-slate-100 rounded-lg text-slate-400 hover:text-slate-700 transition-all duration-200" title="Duplicate">
                          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                          </svg>
                        </button>
                        <button @click.stop="moveField(section, fIdx, 'up')" class="p-1 hover:bg-slate-100 rounded-lg text-slate-400 hover:text-slate-700 transition-all duration-200 disabled:opacity-30" :disabled="fIdx === 0">
                          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                          </svg>
                        </button>
                        <button @click.stop="moveField(section, fIdx, 'down')" class="p-1 hover:bg-slate-100 rounded-lg text-slate-400 hover:text-slate-700 transition-all duration-200 disabled:opacity-30" :disabled="fIdx === section.fields.length - 1">
                          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                          </svg>
                        </button>
                        <button @click.stop="hideField(field)" class="p-1 hover:bg-slate-100 rounded-lg text-slate-400 hover:text-slate-700 transition-all duration-200" title="Hide">
                          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                          </svg>
                        </button>
                        <button @click.stop="removeField(section, fIdx)" class="p-1 hover:bg-red-50 rounded-lg text-slate-400 hover:text-red-600 transition-all duration-200" title="Delete">
                          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                          </svg>
                        </button>
                      </div>

                      <label class="block text-[11px] font-medium text-slate-600 mb-1.5">
                        {{ field.label || 'Untitled Field' }}
                        <span v-if="field.required" class="text-red-500 ml-0.5">*</span>
                      </label>
                      
                      <div v-if="['Text','Email','Phone','Number','URL'].includes(field.type)" 
                           class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-500">
                        {{ field.placeholder || getDefaultPlaceholder(field.type) }}
                      </div>
                      
                      <div v-else-if="field.type === 'Long Text'" 
                           class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-500 min-h-[40px]">
                        {{ field.placeholder || 'Enter long text...' }}
                      </div>
                      
                      <div v-else-if="field.type === 'Password'" 
                           class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-500">
                        ••••••••
                      </div>
                      
                      <div v-else-if="field.type === 'Dropdown'" 
                           class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-500 flex items-center justify-between">
                        <span>{{ field.placeholder || 'Select an option...' }}</span>
                        <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                      </div>
                      
                      <div v-else-if="field.type === 'Radio Button'" class="space-y-1">
                        <div v-for="i in 3" :key="i" class="flex items-center gap-2">
                          <div class="w-3 h-3 rounded-full border-2 border-slate-300"></div>
                          <span class="text-[10px] text-slate-500">Option {{ i }}</span>
                        </div>
                      </div>
                      
                      <div v-else-if="field.type === 'Checkbox'" class="space-y-1">
                        <div v-for="i in 2" :key="i" class="flex items-center gap-2">
                          <div class="w-3 h-3 rounded border-2 border-slate-300"></div>
                          <span class="text-[10px] text-slate-500">Option {{ i }}</span>
                        </div>
                      </div>
                      
                      <div v-else-if="field.type === 'Multi Select'" 
                           class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-500 min-h-[32px]">
                        Select options...
                      </div>
                      
                      <div v-else-if="field.type === 'Date'" 
                           class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-500 flex items-center justify-between">
                        <span>mm/dd/yyyy</span>
                        <span class="text-slate-400">📅</span>
                      </div>
                      
                      <div v-else-if="field.type === 'Time'" 
                           class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-500 flex items-center justify-between">
                        <span>--:-- --</span>
                        <span class="text-slate-400">🕐</span>
                      </div>
                      
                      <div v-else-if="field.type === 'Date & Time'" 
                           class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-500 flex items-center justify-between">
                        <span>mm/dd/yyyy --:-- --</span>
                        <span class="text-slate-400">🕐</span>
                      </div>
                      
                      <div v-else-if="field.type === 'Resume Upload'" 
                           class="border-2 border-dashed border-slate-300 rounded-lg p-4 text-center hover:border-blue-300 transition-colors cursor-pointer bg-slate-50">
                        <span class="text-lg">📎</span>
                        <p class="text-[10px] text-slate-500 mt-1">Click or drag to upload resume</p>
                      </div>
                      
                      <div v-else-if="field.type === 'File Upload'" 
                           class="border-2 border-dashed border-slate-300 rounded-lg p-4 text-center hover:border-blue-300 transition-colors cursor-pointer bg-slate-50">
                        <span class="text-lg">📁</span>
                        <p class="text-[10px] text-slate-500 mt-1">Click or drag to upload file</p>
                      </div>
                      
                      <div v-else-if="field.type === 'Image Upload'" 
                           class="border-2 border-dashed border-slate-300 rounded-lg p-4 text-center hover:border-blue-300 transition-colors cursor-pointer bg-slate-50">
                        <span class="text-lg">🖼️</span>
                        <p class="text-[10px] text-slate-500 mt-1">Click or drag to upload image</p>
                      </div>
                      
                      <div v-else-if="field.type === 'Rating'" class="flex gap-1">
                        <span v-for="i in 5" :key="i" class="text-lg text-slate-300">☆</span>
                      </div>
                      
                      <div v-else-if="field.type === 'Signature'" 
                           class="border-2 border-dashed border-slate-300 rounded-lg p-3 text-center bg-slate-50">
                        <span class="text-lg">✍️</span>
                        <p class="text-[10px] text-slate-500 mt-1">Sign here</p>
                      </div>
                      
                      <div v-else-if="field.type === 'Divider'" class="border-t border-slate-200"></div>
                      
                      <h4 v-else-if="field.type === 'Heading'" class="text-sm font-bold text-slate-800">{{ field.label || 'Section Heading' }}</h4>
                      
                      <p v-else-if="field.type === 'Paragraph'" class="text-xs text-slate-500">This is a paragraph of text that can be used for instructions or descriptions.</p>
                      
                      <div v-else-if="field.type === 'Spacer'" class="h-8"></div>
                      
                      <div v-else class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-500">
                        [{{ field.type }}]
                      </div>
                      
                      <p v-if="field.helpText" class="text-[9px] text-slate-400 mt-1">{{ field.helpText }}</p>
                    </div>

                    <div v-if="section.fields.length === 0" 
                         class="col-span-full border-2 border-dashed border-slate-300 rounded-xl p-8 text-center text-xs transition-all duration-200"
                         :class="dragOverSection?.id === section.id ? 'border-blue-400 text-blue-500 bg-blue-50/50' : 'text-slate-400 hover:border-slate-400'">
                      {{ dragOverSection?.id === section.id ? '✨ Drop field here' : 'Drag fields from the right panel here' }}
                    </div>
                  </div>
                </div>
              </div>

              <div v-if="formData.sections.length === 0" 
                   class="text-center py-20 border-2 border-dashed border-slate-300 rounded-2xl"
                   @dragover.prevent="onDragOverCanvas"
                   @drop.prevent="onDropOnCanvas">
                <div class="w-20 h-20 rounded-2xl bg-slate-100 border border-slate-200 flex items-center justify-center mx-auto mb-4">
                  <span class="text-3xl">📝</span>
                </div>
                <h3 class="text-sm font-bold text-slate-700 mb-2">Start Building Your Application Form</h3>
                <p class="text-xs text-slate-400 mb-4">Add a section first, then drag fields from the right panel.</p>
                <button @click="addSection" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-xs font-semibold shadow-lg hover:shadow-xl transition-all duration-200">
                  ➕ Add First Section
                </button>
              </div>
            </div>
          </div>

          <!-- RIGHT: Field Library + Settings -->
          <aside class="lg:col-span-3 bg-white rounded-2xl border border-slate-200/60 shadow-lg flex flex-col h-[calc(100vh-280px)] overflow-hidden">
            <div class="flex border-b border-slate-200 shrink-0">
              <button @click="rightTab = 'library'" 
                      :class="['flex-1 py-3 text-xs font-semibold transition-all duration-200', 
                        rightTab === 'library' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-slate-400 hover:text-slate-700']">
                <span class="flex items-center justify-center gap-2">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                  </svg>
                  Library
                </span>
              </button>
              <button @click="rightTab = 'settings'" 
                      :class="['flex-1 py-3 text-xs font-semibold transition-all duration-200',
                        rightTab === 'settings' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-slate-400 hover:text-slate-700']">
                <span class="flex items-center justify-center gap-2">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                  </svg>
                  Settings
                </span>
              </button>
            </div>

            <div v-if="rightTab === 'library'" class="flex-1 overflow-y-auto p-4 space-y-4 custom-scrollbar">
              <div class="relative">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input v-model="fieldSearch" type="text" placeholder="Search fields..." 
                       class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 placeholder-slate-400 focus:border-blue-300 focus:ring-2 focus:ring-blue-500/20 outline-none transition-all duration-200" />
              </div>

              <div v-for="category in fieldCategories" :key="category.name" class="space-y-1">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">{{ category.name }}</p>
                <div 
                  v-for="field in category.fields.filter(f => !fieldSearch || f.label.toLowerCase().includes(fieldSearch.toLowerCase()))" 
                  :key="field.type"
                  draggable="true"
                  @dragstart="onDragStart($event, field)"
                  @dragend="onDragEnd"
                  class="flex items-center gap-3 p-2.5 rounded-xl cursor-grab hover:bg-slate-50 transition-all duration-200 border border-transparent hover:border-slate-200 active:cursor-grabbing active:bg-slate-100">
                  <span class="text-lg flex-shrink-0">{{ field.icon }}</span>
                  <div class="flex-1 min-w-0">
                    <span class="text-xs text-slate-700 block">{{ field.label }}</span>
                    <span class="text-[9px] text-slate-400 block truncate">{{ field.type }}</span>
                  </div>
                  <span class="text-[10px] text-slate-300 flex-shrink-0">⟱</span>
                </div>
              </div>
            </div>

            <div v-if="rightTab === 'settings'" class="flex-1 overflow-y-auto p-4 custom-scrollbar">
              <div v-if="!selectedField" class="text-center py-12">
                <span class="text-3xl">⚙️</span>
                <p class="text-xs text-slate-500 mt-2">Select a field to edit its settings.</p>
              </div>
              
              <div v-else class="space-y-4">
                <div>
                  <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">General</p>
                  <div class="space-y-2">
                    <div>
                      <label class="text-[10px] text-slate-600 block mb-1">Label</label>
                      <input v-model="selectedField.label" type="text" placeholder="Field label" 
                             class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 outline-none focus:border-blue-300 focus:ring-2 focus:ring-blue-500/20 placeholder-slate-400 transition-all duration-200" />
                    </div>
                    <div>
                      <label class="text-[10px] text-slate-600 block mb-1">Placeholder</label>
                      <input v-model="selectedField.placeholder" type="text" :placeholder="getDefaultPlaceholder(selectedField.type)" 
                             class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 outline-none focus:border-blue-300 focus:ring-2 focus:ring-blue-500/20 placeholder-slate-400 transition-all duration-200" />
                    </div>
                    <div>
                      <label class="text-[10px] text-slate-600 block mb-1">Help Text</label>
                      <input v-model="selectedField.helpText" type="text" placeholder="Helper text below field" 
                             class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 outline-none focus:border-blue-300 focus:ring-2 focus:ring-blue-500/20 placeholder-slate-400 transition-all duration-200" />
                    </div>
                    <div>
                      <label class="text-[10px] text-slate-600 block mb-1">Default Value</label>
                      <input v-model="selectedField.defaultValue" type="text" placeholder="Default value" 
                             class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 outline-none focus:border-blue-300 focus:ring-2 focus:ring-blue-500/20 placeholder-slate-400 transition-all duration-200" />
                    </div>
                  </div>
                </div>

                <div>
                  <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Validation</p>
                  <div class="space-y-2">
                    <label class="flex items-center justify-between p-2 bg-slate-50 border border-slate-200 rounded-xl cursor-pointer hover:border-slate-300 transition-all duration-200">
                      <span class="text-xs text-slate-600">Required Field</span>
                      <input type="checkbox" v-model="selectedField.required" class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500" />
                    </label>
                    <label class="flex items-center justify-between p-2 bg-slate-50 border border-slate-200 rounded-xl cursor-pointer hover:border-slate-300 transition-all duration-200">
                      <span class="text-xs text-slate-600">Read Only</span>
                      <input type="checkbox" v-model="selectedField.readOnly" class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500" />
                    </label>
                    <div class="grid grid-cols-2 gap-2">
                      <div>
                        <label class="text-[10px] text-slate-600 block mb-1">Min Length</label>
                        <input v-model="selectedField.minLength" type="number" min="0" placeholder="Min" 
                               class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 outline-none focus:border-blue-300 focus:ring-2 focus:ring-blue-500/20 placeholder-slate-400 transition-all duration-200" />
                      </div>
                      <div>
                        <label class="text-[10px] text-slate-600 block mb-1">Max Length</label>
                        <input v-model="selectedField.maxLength" type="number" min="0" placeholder="Max" 
                               class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 outline-none focus:border-blue-300 focus:ring-2 focus:ring-blue-500/20 placeholder-slate-400 transition-all duration-200" />
                      </div>
                    </div>
                  </div>
                </div>

                <div v-if="['Resume Upload','File Upload','Image Upload'].includes(selectedField.type)">
                  <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">File Configuration</p>
                  <div class="space-y-2">
                    <div>
                      <label class="text-[10px] text-slate-600 block mb-1">Allowed File Types</label>
                      <input v-model="selectedField.fileTypes" type="text" placeholder=".pdf, .doc, .docx" 
                             class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 outline-none focus:border-blue-300 focus:ring-2 focus:ring-blue-500/20 placeholder-slate-400 transition-all duration-200" />
                    </div>
                    <div>
                      <label class="text-[10px] text-slate-600 block mb-1">Max File Size (MB)</label>
                      <input v-model="selectedField.maxFileSize" type="number" min="1" max="50" placeholder="5" 
                             class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 outline-none focus:border-blue-300 focus:ring-2 focus:ring-blue-500/20 placeholder-slate-400 transition-all duration-200" />
                    </div>
                    <label class="flex items-center justify-between p-2 bg-slate-50 border border-slate-200 rounded-xl cursor-pointer hover:border-slate-300 transition-all duration-200">
                      <span class="text-xs text-slate-600">Allow Multiple Files</span>
                      <input type="checkbox" v-model="selectedField.allowMultiple" class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500" />
                    </label>
                  </div>
                </div>

                <div v-if="['Dropdown','Radio Button','Checkbox','Multi Select'].includes(selectedField.type)">
                  <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Options</p>
                  <div class="space-y-1.5">
                    <div v-for="(option, oIdx) in selectedField.options" :key="oIdx" class="flex items-center gap-2">
                      <input v-model="selectedField.options[oIdx]" type="text" placeholder="Option {{ oIdx + 1 }}" 
                             class="flex-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 outline-none focus:border-blue-300 focus:ring-2 focus:ring-blue-500/20 placeholder-slate-400 transition-all duration-200" />
                      <button @click="removeOption(selectedField, oIdx)" class="p-1 hover:bg-red-50 rounded-lg text-slate-400 hover:text-red-600 transition-all duration-200">✕</button>
                    </div>
                    <button @click="addOption(selectedField)" class="w-full px-3 py-2 bg-slate-50 border border-dashed border-slate-300 rounded-xl text-xs text-slate-500 hover:border-blue-300 hover:text-blue-600 transition-all duration-200">➕ Add Option</button>
                  </div>
                </div>

                <!-- Updated Appearance Section with 1% to 100% width control -->
                <div>
                  <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Appearance</p>
                  <div class="space-y-2">
                    <div>
                      <label class="text-[10px] text-slate-600 block mb-1">Width</label>
                      <div class="flex items-center gap-3">
                        <div class="flex-1">
                          <input v-model.number="selectedField.width" type="range" min="1" max="100" step="1" 
                                 class="w-full accent-blue-600 h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer" />
                        </div>
                        <div class="flex items-center gap-2 bg-slate-50 border border-slate-200 rounded-xl px-3 py-1.5 min-w-[80px]">
                          <input v-model.number="selectedField.width" type="number" min="1" max="100" step="1"
                                 class="w-12 bg-transparent border-none text-sm text-slate-700 font-semibold text-center outline-none focus:ring-0 p-0" />
                          <span class="text-xs text-slate-500 font-medium">%</span>
                        </div>
                      </div>
                      <div class="flex justify-between text-[9px] text-slate-400 mt-1 px-0.5">
                        <span>1%</span>
                        <span>25%</span>
                        <span>50%</span>
                        <span>75%</span>
                        <span>100%</span>
                      </div>
                      <!-- Quick preset buttons -->
                      <div class="flex gap-1.5 mt-2">
                        <button @click="selectedField.width = 25" 
                                class="px-3 py-1 text-[10px] font-medium bg-slate-50 border border-slate-200 rounded-lg text-slate-600 hover:bg-blue-50 hover:border-blue-300 hover:text-blue-600 transition-all duration-200">
                          25%
                        </button>
                        <button @click="selectedField.width = 33" 
                                class="px-3 py-1 text-[10px] font-medium bg-slate-50 border border-slate-200 rounded-lg text-slate-600 hover:bg-blue-50 hover:border-blue-300 hover:text-blue-600 transition-all duration-200">
                          33%
                        </button>
                        <button @click="selectedField.width = 50" 
                                class="px-3 py-1 text-[10px] font-medium bg-slate-50 border border-slate-200 rounded-lg text-slate-600 hover:bg-blue-50 hover:border-blue-300 hover:text-blue-600 transition-all duration-200">
                          50%
                        </button>
                        <button @click="selectedField.width = 66" 
                                class="px-3 py-1 text-[10px] font-medium bg-slate-50 border border-slate-200 rounded-lg text-slate-600 hover:bg-blue-50 hover:border-blue-300 hover:text-blue-600 transition-all duration-200">
                          66%
                        </button>
                        <button @click="selectedField.width = 75" 
                                class="px-3 py-1 text-[10px] font-medium bg-slate-50 border border-slate-200 rounded-lg text-slate-600 hover:bg-blue-50 hover:border-blue-300 hover:text-blue-600 transition-all duration-200">
                          75%
                        </button>
                        <button @click="selectedField.width = 100" 
                                class="px-3 py-1 text-[10px] font-medium bg-blue-50 border border-blue-300 rounded-lg text-blue-600 hover:bg-blue-100 transition-all duration-200">
                          100%
                        </button>
                      </div>
                    </div>
                    <div>
                      <label class="text-[10px] text-slate-600 block mb-1">Label Position</label>
                      <select v-model="selectedField.labelPosition" 
                              class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 outline-none focus:border-blue-300 focus:ring-2 focus:ring-blue-500/20 transition-all duration-200">
                        <option value="top">Top</option>
                        <option value="left">Left</option>
                        <option value="placeholder">As Placeholder</option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </aside>
        </div>

        <!-- PREVIEW MODAL -->
        <Teleport to="body">
          <Transition name="modal">
            <div v-if="showPreview" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/80 backdrop-blur-md">
              <div class="bg-white rounded-3xl shadow-2xl w-full max-w-3xl max-h-[90vh] overflow-y-auto border border-slate-200/60">
                <div class="p-6 border-b border-slate-200 flex justify-between sticky top-0 bg-white z-10 rounded-t-3xl">
                  <div>
                    <h3 class="text-lg font-bold text-slate-900">Preview: {{ formData.name || 'Untitled' }}</h3>
                    <p class="text-xs text-slate-500 mt-0.5">This is how your form will appear to applicants</p>
                  </div>
                  <button @click="showPreview = false" class="p-2 hover:bg-slate-100 rounded-xl text-slate-400 hover:text-slate-700 transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                  </button>
                </div>
                <div class="p-6 bg-slate-50 space-y-6">
                  <div v-for="section in formData.sections.filter(s => !s.collapsed)" :key="section.id">
                    <h3 class="text-sm font-bold text-slate-800 mb-4 pb-2 border-b border-slate-200">{{ section.name }}</h3>
                    <p v-if="section.description" class="text-xs text-slate-500 mb-3 -mt-3">{{ section.description }}</p>
                    <div class="grid gap-3" :class="getGridClass(section.columns)">
                      <div v-for="field in section.fields.filter(f => !f.hidden)" :key="field.id" 
                           :style="{ gridColumn: `span ${getGridSpan(field.width)} / span ${getGridSpan(field.width)}` }">
                        <label class="block text-xs font-medium text-slate-600 mb-1">{{ field.label }} <span v-if="field.required" class="text-red-500">*</span></label>
                        <input v-if="['Text','Number','Email','Phone','URL'].includes(field.type)" 
                               :type="getInputType(field.type)" :placeholder="field.placeholder" 
                               class="w-full px-3 py-2 bg-white border border-slate-300 rounded-xl text-sm text-slate-700 placeholder-slate-400 focus:border-blue-300 focus:ring-2 focus:ring-blue-500/20 outline-none transition-all duration-200" />
                        <textarea v-else-if="field.type === 'Long Text'" rows="3" :placeholder="field.placeholder" 
                                  class="w-full px-3 py-2 bg-white border border-slate-300 rounded-xl text-sm text-slate-700 placeholder-slate-400 focus:border-blue-300 focus:ring-2 focus:ring-blue-500/20 outline-none transition-all duration-200"></textarea>
                        <select v-else-if="['Dropdown','Multi Select'].includes(field.type)" 
                                class="w-full px-3 py-2 bg-white border border-slate-300 rounded-xl text-sm text-slate-600 focus:border-blue-300 focus:ring-2 focus:ring-blue-500/20 outline-none transition-all duration-200">
                          <option>{{ field.placeholder || 'Select...' }}</option>
                        </select>
                        <div v-else-if="['Resume Upload','File Upload','Image Upload'].includes(field.type)" 
                             class="border-2 border-dashed border-slate-300 rounded-xl p-6 text-center cursor-pointer hover:border-blue-300 transition-all duration-200 bg-white">
                          <span class="text-2xl">📁</span>
                          <p class="text-xs text-slate-500 mt-1">Click to upload</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </Transition>
        </Teleport>

        <!-- DELETE CONFIRMATION -->
        <Teleport to="body">
          <Transition name="modal">
            <div v-if="showDeleteConfirm" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/80 backdrop-blur-md">
              <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md p-8 border border-slate-200/60 text-center">
                <div class="w-16 h-16 rounded-2xl bg-red-50 flex items-center justify-center mx-auto mb-4">
                  <span class="text-3xl">🗑️</span>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-2">Delete Application Form</h3>
                <p class="text-sm text-slate-500 mb-6">Are you sure? This action cannot be undone.</p>
                <div class="flex justify-center gap-3">
                  <button @click="showDeleteConfirm = false" 
                          class="px-6 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-sm font-medium transition-all duration-200">
                    Cancel
                  </button>
                  <button @click="deleteApplicationForm" 
                          class="px-6 py-2.5 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-500 hover:to-red-600 text-white rounded-xl text-sm font-semibold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-red-500/25">
                    Delete
                  </button>
                </div>
              </div>
            </div>
          </Transition>
        </Teleport>

        <!-- UNPUBLISH CONFIRMATION MODAL -->
        <Teleport to="body">
          <Transition name="modal">
            <div v-if="showUnpublishConfirm" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/80 backdrop-blur-md">
              <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md p-8 border border-slate-200/60 text-center">
                <div class="w-16 h-16 rounded-2xl bg-amber-50 flex items-center justify-center mx-auto mb-4">
                  <span class="text-3xl">✏️</span>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-2">Unpublish & Edit Form</h3>
                <p class="text-sm text-slate-500 mb-6">
                  This will change the form status to <strong>Draft</strong> so you can make edits.
                  <br><br>
                  <span class="text-amber-600">Note:</span> The form will no longer be publicly accessible until you publish it again.
                </p>
                <div class="flex justify-center gap-3">
                  <button @click="showUnpublishConfirm = false" 
                          class="px-6 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-sm font-medium transition-all duration-200">
                    Cancel
                  </button>
                  <button @click="confirmUnpublish" 
                          class="px-6 py-2.5 bg-gradient-to-r from-amber-600 to-amber-700 hover:from-amber-500 hover:to-amber-600 text-white rounded-xl text-sm font-semibold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-amber-500/25">
                    Unpublish & Edit
                  </button>
                </div>
              </div>
            </div>
          </Transition>
        </Teleport>

      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Hrsidebar from '@/Components/Hrsidebar.vue'; // ✅ ADDED THIS IMPORT

const props = defineProps({
    template: { type: Object, default: null },
    templates: { type: Array, default: () => [] },
});

const page = usePage();
const isEdit = computed(() => !!props.template);

const rightTab = ref('library');
const showPreview = ref(false);
const showDeleteConfirm = ref(false);
const showUnpublishConfirm = ref(false);
const fieldSearch = ref('');
const selectedSection = ref(null);
const selectedField = ref(null);
const saving = ref(false);
const dragOverSection = ref(null);
const errors = ref({});

const formData = reactive({
    id: null,
    name: 'New Application Form',
    description: '',
    status: 'draft',
    category: 'general_employment',
    lastModified: new Date().toLocaleString(),
    sections: [],
});

onMounted(() => {
    if (props.template) {
        formData.id = props.template.id;
        formData.name = props.template.name;
        formData.description = props.template.description || '';
        formData.status = props.template.status || 'draft';
        formData.category = props.template.category || 'general_employment';
        formData.sections = props.template.sections?.map(s => ({
            ...s,
            fields: s.fields?.map(f => ({
                ...f,
                options: f.options || [],
                fileTypes: f.fileTypes || '.pdf,.doc,.docx',
                maxFileSize: f.maxFileSize || 5,
                allowMultiple: f.allowMultiple || false,
            })) || []
        })) || [];
        formData.lastModified = props.template.updated_at ? new Date(props.template.updated_at).toLocaleString() : new Date().toLocaleString();
    }
});

// ... rest of your existing JavaScript code ...
// (The fieldCategories, helper functions, drag & drop, sections, fields, API functions, confirmUnpublish, etc. remain exactly the same)
</script>

<style scoped>
/* Custom Scrollbar */
.custom-scrollbar::-webkit-scrollbar {
  width: 4px;
}

.custom-scrollbar::-webkit-scrollbar-track {
  background: #f1f5f9;
  border-radius: 10px;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 10px;
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
  background: #94a3b8;
}

/* Background Grid Pattern */
.bg-grid-slate-100 {
  background-image: radial-gradient(circle, #e2e8f0 1px, transparent 1px);
  background-size: 24px 24px;
}

/* Modal Transitions */
.modal-enter-active,
.modal-leave-active {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.modal-enter-from {
  opacity: 0;
  transform: scale(0.95);
}

.modal-leave-to {
  opacity: 0;
  transform: scale(0.95);
}

/* Glass Morphism Effect */
.backdrop-blur-sm {
  backdrop-filter: blur(8px);
}

/* Shadow Elevation System */
.shadow-3xl {
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

/* Hover Float Effect */
.hover\:shadow-2xl:hover {
  transform: translateY(-4px);
}

/* Gradient Text */
.bg-clip-text {
  -webkit-background-clip: text;
  background-clip: text;
}

/* Range Input Styling */
input[type="range"]::-webkit-slider-thumb {
  -webkit-appearance: none;
  appearance: none;
  width: 18px;
  height: 18px;
  border-radius: 50%;
  background: #2563eb;
  cursor: pointer;
  box-shadow: 0 2px 8px rgba(37, 99, 235, 0.3);
  transition: all 0.2s;
}

input[type="range"]::-webkit-slider-thumb:hover {
  transform: scale(1.15);
  box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4);
}

input[type="range"]::-moz-range-thumb {
  width: 18px;
  height: 18px;
  border-radius: 50%;
  background: #2563eb;
  cursor: pointer;
  border: none;
  box-shadow: 0 2px 8px rgba(37, 99, 235, 0.3);
}

input[type="range"]::-moz-range-thumb:hover {
  transform: scale(1.15);
  box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4);
}

input[type="range"] {
  -webkit-appearance: none;
  appearance: none;
  height: 6px;
  border-radius: 3px;
  outline: none;
  transition: all 0.2s;
}

input[type="range"]::-webkit-slider-runnable-track {
  height: 6px;
  border-radius: 3px;
}

input[type="range"]::-moz-range-track {
  height: 6px;
  border-radius: 3px;
  background: #e2e8f0;
}

/* Number Input Styling */
input[type="number"]::-webkit-inner-spin-button,
input[type="number"]::-webkit-outer-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

input[type="number"] {
  -moz-appearance: textfield;
}
</style>