@extends('admin.layouts.admin')

@section('title', 'Gallery Photos')

@section('content')
<div class="space-y-8">

    <!-- Header -->
    <div>
        <h2 class="text-2xl font-extrabold text-slate-900 flex items-center gap-2">
            <i data-lucide="image" class="text-teal-600"></i>
            Gallery Photos
        </h2>
        <p class="text-xs text-slate-500 mt-1">Manage photo grid items displayed on the public gallery page.</p>
    </div>

    <!-- Dual Layout: Form & Photo Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Form Add (4 Columns) -->
        <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-slate-200/60 shadow-sm space-y-4 self-start">
            <h3 class="font-extrabold text-slate-800 text-base border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="plus-circle" class="text-teal-600 w-5 h-5"></i>
                Add Photo Item
            </h3>

            <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs mt-4">
                @csrf
                <div>
                    <label class="block font-bold text-slate-600 mb-1.5">Photo Title *</label>
                    <input type="text" name="title" required class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900" placeholder="e.g. Sports Day Relay Run">
                </div>

                <div>
                    <label class="block font-bold text-slate-600 mb-1.5">Upload Image File *</label>
                    <input type="file" name="image" required class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900 bg-slate-50">
                    <span class="block text-[10px] text-slate-400 mt-1">Supported: JPG, JPEG, PNG, WEBP, GIF (Max 5MB).</span>
                </div>

                <div>
                    <label class="block font-bold text-slate-600 mb-1.5">Event Type / Filter *</label>
                    <select name="type" required class="w-full px-3 py-2 border border-slate-200 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-900">
                        <option value="academic">Academic & Seminars</option>
                        <option value="cultural">Cultural Festival</option>
                        <option value="sports">Sports Day</option>
                        <option value="graduation">Convocation Ceremony</option>
                    </select>
                </div>

                <button type="submit" class="w-full py-2.5 bg-blue-900 text-white font-bold rounded-lg hover:bg-blue-950 transition flex items-center justify-center gap-1.5 uppercase shadow-sm">
                    <i data-lucide="upload-cloud" class="w-4 h-4"></i>
                    <span>Add to Gallery</span>
                </button>
            </form>
        </div>

        <!-- Photo Grid List (8 Columns) -->
        <div class="lg:col-span-8 bg-white p-6 rounded-2xl border border-slate-200/60 shadow-sm space-y-4">
            <h3 class="font-extrabold text-slate-800 text-base border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="grid" class="text-teal-600 w-5 h-5"></i>
                Photo Records Grid
            </h3>

            @if($galleryItems->isEmpty())
                <div class="py-12 text-center text-xs text-slate-400">
                    <i data-lucide="image-off" class="w-10 h-10 mx-auto mb-2 text-slate-300"></i>
                    <span>No photos in database. Add a photo to get started.</span>
                </div>
            @else
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach($galleryItems as $item)
                        <div class="bg-slate-50 border border-slate-200 rounded-xl overflow-hidden shadow-sm flex flex-col justify-between group">
                            <div class="aspect-video bg-slate-200 relative overflow-hidden">
                                <img src="{{ $item->url }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                                <span class="absolute top-2 left-2 bg-blue-950/80 text-white text-[9px] font-bold px-1.5 py-0.5 rounded uppercase tracking-wider">{{ $item->type }}</span>
                            </div>
                            <div class="p-3 space-y-2 flex-grow flex flex-col justify-between">
                                <h4 class="font-bold text-xs text-slate-800 line-clamp-1">{{ $item->title }}</h4>
                                
                                <div class="flex justify-between items-center pt-2 border-t border-slate-200/60 text-[10px]">
                                    <form action="{{ route('admin.gallery.toggle', $item) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="font-bold transition {{ $item->is_active ? 'text-teal-600' : 'text-red-500' }}">
                                            {{ $item->is_active ? 'Visible' : 'Hidden' }}
                                        </button>
                                    </form>
                                    
                                    <form action="{{ route('admin.gallery.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete this image from gallery?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:text-red-600 transition">
                                            <i data-lucide="trash" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>

</div>
@endsection
