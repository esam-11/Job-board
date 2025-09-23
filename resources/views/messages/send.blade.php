@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card mt-4">
                    <div class="card-header bg-primary text-white">
                     send message to candidate
                    </div>
                    <div class="card-body">
                        <!-- بيانات المرشح -->
                        <div class="mb-4 p-2 bg-light border rounded">
                            <strong> name:</strong> {{ $application->user->name }}<br>
                            <strong> email :</strong> {{ $application->user->email }}<br>
                            <strong>phone :</strong> {{ $application->contact_phone ?? '-' }}<br>
                            <strong>Date  of application :</strong> {{ $application->created_at->format('Y-m-d') }}<br>
                            <strong>job:</strong> {{ $application->jobListing->title ?? '-' }}<br>
                            <strong>compony:</strong> {{ $application->jobListing->company->name ?? '-' }}
                        </div>

                     
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('messages.store', $application->user->id) }}"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="message" class="form-label"> message</label>
                                <textarea class="form-control" id="message" name="message" rows="5" required
                                    placeholder=" write here..." maxlength="1000"
                                    oninput="updateCharCount()"></textarea>
                                <small class="text-muted" id="charCount"> = count of words: 0/1000</small>
                            </div>
                            <div class="mb-3">
                                <label for="attachment" class="form-label"> send file  (optional)</label>
                                <input type="file" class="form-control" id="attachment" name="attachment"
                                    accept=".pdf,.doc,.docx,.jpg,.png">
                            </div>
                            <div class="d-flex justify-content-between">
                                <a href="{{ url()->previous() }}" class="btn btn-secondary">close</a>
                                <button type="submit" class="btn btn-success">send</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- عداد الأحرف للرسالة -->
    <script>
        function updateCharCount() {
            var textarea = document.getElementById('message');
            var count = textarea.value.length;
            document.getElementById('charCount').innerText = 'عدد الأحرف: ' + count + '/1000';
        }
        document.addEventListener('DOMContentLoaded', updateCharCount);
    </script>
@endsection