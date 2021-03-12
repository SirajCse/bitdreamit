@extends('layouts.contentLayoutMaster')
{{-- title --}}
@section('title','Form Layout')
@section('content')
    <!-- Basic Vertical form layout section start -->
    <section id="basic-vertical-layouts">
        <div class="row match-height">
            <div class="col-md-12 col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Create Role with permission</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form form-vertical" action="{{route('admin.user.role.update')}}" method="post">
                                @csrf
                                <input type="hidden" name="id" value="{{$role->id}}">
                                <div class="form-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="first-name-icon">Role Name</label>
                                                <div class="position-relative has-icon-left col-sm-12">
                                                    <input type="text" id="role-name-icon" class="form-control" name="name" value="{{$role->name}}" placeholder="Role Name">
                                                    <div class="form-control-position">
                                                        <i class="bx bx-user"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        {{--<div class="col-12">
                                            <div class="form-group">
                                                <label for="first-name-icon">Role Details</label>
                                                --}}{{--<textarea id="my-editor" name="content" class="form-control">{!! old('content', 'test editor content') !!}</textarea>--}}{{--
                                                --}}{{--<script src="https://cdn.tiny.cloud/1/thzddt6k1874f0m7qzuwq9jz7b4cnbbkytn0zi18yub9sypk/tinymce/5/tinymce.min.js"></script>
                                                <textarea name="content" class="form-control my-editor">{!! old('content', 'test editor content') !!}</textarea>--}}{{--
                                            </div>
                                        </div>--}}
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="info-id-icon">Permission</label>
                                                <div class="form-group row">
                                                    <ul class="list-unstyled mb-0">
                                                        @foreach ($all_permission as $data)
                                                            <li class="d-inline-block mr-2 mb-1">
                                                                <fieldset>
                                                                    <div class="custom-control custom-checkbox">
                                                                        <input type="checkbox"  @if($role->hasPermissionTo($data->name)) {{'checked'}} @endif name="permissions[{{$data->name}}]" >
                                                                        <label>{{$data->name}}</label>
                                                                    </div>
                                                                </fieldset>
                                                            </li>
                                                        @endforeach

                                                    </ul>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 d-flex justify-content-end">
                                            <button type="submit" class="btn btn-primary mr-1 mb-1">Submit</button>
                                            <button type="reset" class="btn btn-light-secondary mr-1 mb-1">Reset</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- // Basic Vertical form layout section end -->

@endsection

{{-- page scripts --}}
@section('page-scripts')
    {{--<script src="//cdn.ckeditor.com/4.6.2/standard/ckeditor.js"></script>
    <script>
        var options = {
            filebrowserImageBrowseUrl: '/filemanager?type=Images',
            filebrowserImageUploadUrl: '/filemanager/upload?type=Images&_token=',
            filebrowserBrowseUrl: '/filemanager?type=Files',
            filebrowserUploadUrl: '/filemanager/upload?type=Files&_token='
        };
    </script>
    <script>
        CKEDITOR.replace('my-editor', options);
    </script>--}}


   {{-- <script>
        var editor_config = {
            path_absolute : "/",
            selector: 'textarea.my-editor',
            relative_urls: false,
            plugins: [
                "advlist autolink lists link image charmap print preview hr anchor pagebreak",
                "searchreplace wordcount visualblocks visualchars code fullscreen",
                "insertdatetime media nonbreaking save table directionality",
                "emoticons template paste textpattern"
            ],
            toolbar: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image media",
            file_picker_callback : function(callback, value, meta) {
                var x = window.innerWidth || document.documentElement.clientWidth || document.getElementsByTagName('body')[0].clientWidth;
                var y = window.innerHeight|| document.documentElement.clientHeight|| document.getElementsByTagName('body')[0].clientHeight;

                var cmsURL = editor_config.path_absolute + 'filemanager?editor=' + meta.fieldname;
                if (meta.filetype == 'image') {
                    cmsURL = cmsURL + "&type=Images";
                } else {
                    cmsURL = cmsURL + "&type=Files";
                }

                tinyMCE.activeEditor.windowManager.openUrl({
                    url : cmsURL,
                    title : 'Filemanager',
                    width : x * 0.8,
                    height : y * 0.8,
                    resizable : "yes",
                    close_previous : "no",
                    onMessage: (api, message) => {
                        callback(message.content);
                    }
                });
            }
        };

        tinymce.init(editor_config);
    </script>--}}
@endsection
