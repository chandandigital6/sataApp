@extends('admin.layouts.master')

@section('content')
    @include('utlis.errors')
    @include('utlis.message')
    <div class="container mt-3">
        <div class="card">
            <table class="w-100">
                <thead class="bg-primary text-center p-5">
                <tr>
                    <th>Update Advotisement</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td>
                        <form action="{{route('admin.top_advotisement.update')}}" method="post">
                            @csrf
                            @method('PUT')
                            <div class="form-group mt-3">
                                <textarea type="text"
                                          class="ckeditor form-control "
                                          name="top_advotisement" id="top_advotisement"
                                          placeholder="Enter Today Result">
                                   @if(!empty($data))
                                        {{$data->top_advotisement}}
                                    @endif
                                </textarea>
                                <div class="text-center mt-3">
                                    <button class="btn btn-primary">
                                        Update
                                    </button>
                                </div>
                            </div>
                        </form>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
@section('custom-scripts')
<script src="https://cdn.ckeditor.com/4.8.0/full-all/ckeditor.js"></script>
<script>
CKEDITOR.replace('editor', {
  skin: 'moono',
  enterMode: CKEDITOR.ENTER_BR,
  shiftEnterMode:CKEDITOR.ENTER_P,
  toolbar: [{ name: 'basicstyles', groups: [ 'basicstyles' ], items: [ 'Bold', 'Italic', 'Underline', "-", 'TextColor', 'BGColor' ] },
             { name: 'styles', items: [ 'Format', 'Font', 'FontSize' ] },
             { name: 'scripts', items: [ 'Subscript', 'Superscript' ] },
             { name: 'justify', groups: [ 'blocks', 'align' ], items: [ 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock' ] },
             { name: 'paragraph', groups: [ 'list', 'indent' ], items: [ 'NumberedList', 'BulletedList', '-', 'Outdent', 'Indent'] },
             { name: 'links', items: [ 'Link', 'Unlink' ] },
             { name: 'insert', items: [ 'Image'] },
             { name: 'spell', items: [ 'jQuerySpellChecker' ] },
             { name: 'table', items: [ 'Table' ] }
             ],
});

</script>
@endsection
