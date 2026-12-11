@if(session('success'))
    <div class="alert alert-success" data-dismiss>{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-error" data-dismiss>{{ session('error') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-error">
        <strong>Terdapat kesalahan input:</strong>
        <ul style="margin:6px 0 0;padding-left:18px">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
