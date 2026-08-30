@extends('admin.layouts.admin')

@section('title', 'Inquiries Inbox')

@section('content')
<div class="space-y-8" x-data="{ selectedInquiry: null }">

    <!-- Header -->
    <div>
        <h2 class="text-2xl font-extrabold text-slate-900 flex items-center gap-2">
            <i data-lucide="inbox" class="text-teal-600"></i>
            Inquiries Inbox
        </h2>
        <p class="text-xs text-slate-500 mt-1">Review contact questions and admissions forms submitted by public website visitors.</p>
    </div>

    <!-- Table List -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/60 shadow-sm space-y-4">
        <h3 class="font-extrabold text-slate-800 text-base border-b border-slate-100 pb-3 flex items-center gap-2">
            <i data-lucide="mails" class="text-teal-600 w-5 h-5"></i>
            Incoming User Submissions
        </h3>

        @if($inquiries->isEmpty())
            <div class="py-12 text-center text-xs text-slate-400">
                <i data-lucide="mail-warning" class="w-10 h-10 mx-auto mb-2 text-slate-300"></i>
                <span>Inbox is empty. No inquiries logged.</span>
            </div>
        @else
            <div class="overflow-x-auto rounded-xl border border-slate-200">
                <table class="w-full text-left border-collapse text-xs md:text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-bold">
                            <th class="p-3">Date</th>
                            <th class="p-3">Sender Details</th>
                            <th class="p-3">Interested Course</th>
                            <th class="p-3">Subject / Message</th>
                            <th class="p-3 text-center">Status</th>
                            <th class="p-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white text-slate-600">
                        @foreach($inquiries as $inquiry)
                            <tr class="hover:bg-slate-50/40">
                                <td class="p-3 text-slate-400 font-semibold font-mono">{{ $inquiry->created_at->format('d-M-Y H:i') }}</td>
                                <td class="p-3">
                                    <div class="font-bold text-slate-800">{{ $inquiry->name }}</div>
                                    <div class="text-[10px] text-slate-500 font-mono">{{ $inquiry->email }}</div>
                                    <div class="text-[10px] text-slate-500 font-mono">{{ $inquiry->phone }}</div>
                                </td>
                                <td class="p-3"><span class="bg-teal-50 text-teal-800 text-[10px] font-bold px-2 py-0.5 rounded">{{ $inquiry->course ?? 'General Enquiry' }}</span></td>
                                <td class="p-3">
                                    <div class="font-bold text-slate-800 line-clamp-1">{{ $inquiry->subject }}</div>
                                    <div class="text-xs text-slate-400 truncate max-w-[200px]">{{ $inquiry->message }}</div>
                                </td>
                                <td class="p-3 text-center">
                                    @if($inquiry->status === 'pending')
                                        <span class="bg-red-100 text-red-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase">Pending</span>
                                    @elseif($inquiry->status === 'contacted')
                                        <span class="bg-blue-100 text-blue-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase">Contacted</span>
                                    @else
                                        <span class="bg-teal-100 text-teal-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase">Resolved</span>
                                    @endif
                                </td>
                                <td class="p-3 text-center flex items-center justify-center gap-2 mt-1">
                                    <button @click="selectedInquiry = { id: '{{ $inquiry->id }}', name: '{{ addslashes($inquiry->name) }}', email: '{{ $inquiry->email }}', phone: '{{ $inquiry->phone }}', course: '{{ $inquiry->course }}', subject: '{{ addslashes($inquiry->subject) }}', message: '{{ addslashes($inquiry->message) }}', status: '{{ $inquiry->status }}' }" class="p-1 hover:text-blue-900 transition" title="View Details">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </button>
                                    
                                    <form action="{{ route('admin.inquiries.destroy', $inquiry) }}" method="POST" class="inline" onsubmit="return confirm('Delete this inquiry permanently from database?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1 hover:text-red-600 transition" title="Delete">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Inquiry Details Lightbox Modal -->
    <div x-show="selectedInquiry !== null" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-sm" style="display: none;" @keydown.escape.window="selectedInquiry = null">
        <div class="bg-white rounded-2xl shadow-2xl max-w-xl w-full overflow-hidden border border-slate-100" @click.away="selectedInquiry = null">
            <!-- Header -->
            <div class="bg-blue-950 text-white px-6 py-4 flex justify-between items-center">
                <h4 class="font-extrabold text-sm">Inquiry Review Cell</h4>
                <button @click="selectedInquiry = null" class="text-slate-300 hover:text-white"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            
            <!-- Body -->
            <div class="p-6 space-y-4 text-xs md:text-sm text-slate-600">
                <div class="grid grid-cols-2 gap-4 border-b border-slate-100 pb-4">
                    <div>
                        <span class="block text-[10px] uppercase font-bold text-slate-400">Sender Name</span>
                        <strong class="text-blue-950" x-text="selectedInquiry?.name"></strong>
                    </div>
                    <div>
                        <span class="block text-[10px] uppercase font-bold text-slate-400">Interested Course</span>
                        <strong class="text-teal-700" x-text="selectedInquiry?.course || 'General Inquiry'"></strong>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 border-b border-slate-100 pb-4">
                    <div>
                        <span class="block text-[10px] uppercase font-bold text-slate-400">Email Address</span>
                        <a :href="'mailto:' + selectedInquiry?.email" class="font-bold text-blue-900 underline" x-text="selectedInquiry?.email"></a>
                    </div>
                    <div>
                        <span class="block text-[10px] uppercase font-bold text-slate-400">Phone Number</span>
                        <a :href="'tel:' + selectedInquiry?.phone" class="font-bold text-blue-900 underline" x-text="selectedInquiry?.phone"></a>
                    </div>
                </div>

                <div class="border-b border-slate-100 pb-4">
                    <span class="block text-[10px] uppercase font-bold text-slate-400">Subject</span>
                    <strong class="text-slate-800" x-text="selectedInquiry?.subject"></strong>
                </div>

                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200/50">
                    <span class="block text-[10px] uppercase font-bold text-slate-400 mb-2">Message Body</span>
                    <p class="text-xs leading-relaxed text-slate-700" x-text="selectedInquiry?.message"></p>
                </div>

                <!-- Update Status Form -->
                <form :action="'{{ url('/admin/inquiries') }}/' + selectedInquiry?.id + '/status'" method="POST" class="pt-4 border-t border-slate-100 flex items-center justify-between gap-4">
                    @csrf
                    @method('PATCH')
                    
                    <div class="flex items-center gap-2">
                        <label class="font-bold text-slate-700 text-xs">Update Status:</label>
                        <select name="status" :value="selectedInquiry?.status" @change="selectedInquiry.status = $event.target.value" class="px-2.5 py-1.5 border border-slate-200 rounded-lg text-xs bg-white focus:outline-none focus:ring-2 focus:ring-blue-900">
                            <option value="pending">Pending</option>
                            <option value="contacted">Contacted</option>
                            <option value="resolved">Resolved</option>
                        </select>
                    </div>

                    <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded-lg text-xs font-bold hover:bg-teal-700 transition shadow">
                        Save Status
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
