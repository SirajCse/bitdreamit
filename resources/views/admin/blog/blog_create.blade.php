@extends('layouts.contentLayoutMaster')
{{-- page title --}}
@section('title','Service Create')
{{-- vendor styles --}}
@section('vendor-styles')
    <link rel="stylesheet" type="text/css" href="{{asset('backend/vendors/css/extensions/toastr.css')}}">
@endsection
{{-- page styles --}}
@section('page-styles')
    <link rel="stylesheet" type="text/css" href="{{asset('backend/css/pages/page-users.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('backend/css/plugins/extensions/toastr.css')}}">
@endsection
@section('content')
    <section id="basic-vertical-layouts">
        <div class="row match-height">
            <div class="col-md-12 col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Create Role with permission</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form method="POST" action="">
                                @csrf
                                <div class="row">
                                    <div class="col-md-9">
                                        <div class="tabbable-custom">
                                            <ul class="nav nav-tabs ">
                                                <li class="nav-item">
                                                    <a href="#tab_detail" class="nav-link active"
                                                       data-toggle="tab">Detail </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="#tab_history" class="nav-link" data-toggle="tab">Revision
                                                        History </a>
                                                </li>
                                            </ul>
                                            <div class="tab-content">
                                                <div class="tab-pane active" id="tab_detail">
                                                    <div class="form-group">
                                                        <label for="name" class="control-label required">Name</label>
                                                        <input class="form-control" placeholder="Name"
                                                               data-counter="120" name="name"
                                                               type="text" id="name">
                                                    </div>

                                                    <div class="form-group ">
                                                        <div id="edit-slug-box" class="hidden">
                                                            <label class="control-label required" for="current-slug">Permalink:</label>
                                                            <span id="sample-permalink">
                                                                    <a class="permalink" target="_blank"
                                                                       href="https://www.tyreexpress.ebitdit.com/news/?preview=true ">
                                                                        <span class="default-slug">https://www.tyreexpress.ebitdit.com/news/
                                                                            <span id="editable-post-name"></span>
                                                                        </span>
                                                                    </a>
    </span>
                                                            <span id="edit-slug-buttons">
        <button type="button" class="btn btn-secondary" id="change_slug">Edit</button>
        <button type="button" class="save btn btn-secondary" id="btn-ok">OK</button>
        <button type="button" class="cancel button-link">Cancel</button>
                    <a class="btn btn-info btn-preview" target="_blank"
                       href="https://www.tyreexpress.ebitdit.com/news/?preview=true">Preview</a>
            </span>
                                                        </div>
                                                        <input type="hidden" id="current-slug" name="slug" value="">
                                                        <div
                                                            data-url="https://www.tyreexpress.ebitdit.com/ajax/slug/create"
                                                            data-view="https://www.tyreexpress.ebitdit.com/news/"
                                                            id="slug_id"
                                                            data-id="0"></div>
                                                        <input type="hidden" name="slug_id" value="0">


                                                    </div>
                                                    <input type="hidden" name="model" value="Botble\Blog\Models\Post">

                                                    <div class="form-group">

                                                        <label for="description"
                                                               class="control-label">Description</label>
                                                        <textarea class="form-control" rows="4"
                                                                  placeholder="Short description"
                                                                  data-counter="400" name="description" cols="50"
                                                                  id="description"></textarea>


                                                    </div>

                                                    <div class="form-group">

                                                        <label for="is_featured" class="control-label">Is
                                                            featured?</label>

                                                        <div class="onoffswitch">
                                                            <input type="hidden" name="is_featured" value="0">
                                                            <input type="checkbox" name="is_featured"
                                                                   class="onoffswitch-checkbox"
                                                                   id="is_featured" value="1" class="form-control">
                                                            <label class="onoffswitch-label" for="is_featured">
                                                                <span class="onoffswitch-inner"></span>
                                                                <span class="onoffswitch-switch"></span>
                                                            </label>
                                                        </div>


                                                    </div>

                                                    <div class="form-group">
                                                        <label for="content" class="control-label">Content</label>
                                                        <textarea class="form-control form-control editor-ckeditor"
                                                                  rows="4"
                                                                  placeholder="Short description" with-short-code
                                                                  id="content"
                                                                  name="content" cols="50"></textarea>
                                                    </div>

                                                    <div class="clearfix"></div>
                                                </div>
                                                <div class="tab-pane" id="tab_history">
                                                    <div class="form-group" style="min-height: 400px;">
                                                        <table class="table table-bordered table-striped" id="table">
                                                            <thead>
                                                            <tr>
                                                                <th>Author</th>
                                                                <th>Column</th>
                                                                <th>Origin</th>
                                                                <th>After changes</th>
                                                                <th>Created At</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            <tr class="text-center">
                                                                <td colspan="5">No record</td>
                                                            </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>


                                        <div id="advanced-sortables" class="meta-box-sortables">
                                            <div id="seo_wrap" class="widget meta-boxes">
                                                <div class="widget-title">
                                                    <h4><span>Search Engine Optimize</span></h4>
                                                </div>
                                                <div class="widget-body">
                                                    <a href="#" class="btn-trigger-show-seo-detail">Edit SEO meta</a>
                                                    <div class="seo-preview">
                                                        <p class="default-seo-description ">Setup meta title &amp;
                                                            description to make your
                                                            site easy to discovered on search engines such as Google</p>
                                                        <div class="existed-seo-meta  hidden ">
        <span class="page-title-seo">

        </span>

                                                            <div class="page-url-seo ws-nm">
                                                                <p>-</p>
                                                            </div>

                                                            <div class="ws-nm">
                                                                <span style="color: #70757a;">Feb 21, 2021 - </span>
                                                                <span class="page-description-seo">

            </span>
                                                            </div>
                                                        </div>
                                                    </div>


                                                    <div class="seo-edit-section hidden">
                                                        <hr>
                                                        <div class="form-group">
                                                            <label for="seo_title" class="control-label">SEO
                                                                Title</label>
                                                            <input class="form-control" id="seo_title"
                                                                   placeholder="SEO Title"
                                                                   data-counter="120" name="seo_meta[seo_title]"
                                                                   type="text">
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="seo_description" class="control-label">SEO
                                                                description</label>
                                                            <textarea class="form-control" rows="3" id="seo_description"
                                                                      placeholder="SEO description" data-counter="155"
                                                                      name="seo_meta[seo_description]"
                                                                      cols="50"></textarea>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div
                                            class="widget meta-boxes form-actions form-actions-default action-horizontal">
                                            <div class="widget-title">
                                                <h4>
                                                    <span>Publish</span>
                                                </h4>
                                            </div>
                                            <div class="widget-body">
                                                <div class="btn-set">
                                                    <button type="submit" name="submit" value="save"
                                                            class="btn btn-info">
                                                        <i class="fa fa-save"></i> Save
                                                    </button>
                                                    &nbsp;
                                                    <button type="submit" name="submit" value="apply"
                                                            class="btn btn-success">
                                                        <i class="fa fa-check-circle"></i> Save &amp; Edit
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="waypoint"></div>
                                        <div class="form-actions form-actions-fixed-top hidden">
                                            <ol class="breadcrumb">

                                                <li class="breadcrumb-item"><a
                                                        href="https://www.tyreexpress.ebitdit.com/admin">Dashboard</a>
                                                </li>


                                                <li class="breadcrumb-item"><a
                                                        href="https://www.tyreexpress.ebitdit.com/admin/posts">Blog</a>
                                                </li>


                                                <li class="breadcrumb-item active">Create new post</li>

                                            </ol>


                                            <div class="btn-set">
                                                <button type="submit" name="submit" value="save" class="btn btn-info">
                                                    <i class="fa fa-save"></i> Save
                                                </button>
                                                &nbsp;
                                                <button type="submit" name="submit" value="apply"
                                                        class="btn btn-success">
                                                    <i class="fa fa-check-circle"></i> Save &amp; Edit
                                                </button>
                                            </div>
                                        </div>


                                        <div class="widget meta-boxes">
                                            <div class="widget-title">
                                                <h4><label for="status" class="control-label required">Status</label>
                                                </h4>
                                            </div>
                                            <div class="widget-body">
                                                <div class="ui-select-wrapper">
                                                    <select class="form-control ui-select ui-select" id="status"
                                                            name="status">
                                                        <option value="published">Published</option>
                                                        <option value="draft">Draft</option>
                                                        <option value="pending">Pending</option>
                                                    </select>
                                                    <svg class="svg-next-icon svg-next-icon-size-16">
                                                        <use xmlns:xlink="http://www.w3.org/1999/xlink"
                                                             xlink:href="#select-chevron"></use>
                                                    </svg>
                                                </div>


                                            </div>
                                        </div>
                                        <div class="widget meta-boxes">
                                            <div class="widget-title">
                                                <h4><label for="format_type"
                                                           class="control-label required">Format</label></h4>
                                            </div>
                                            <div class="widget-body">
                                                <div class="mt-radio-list"><label>
                                                        <input type="radio"
                                                               value=""
                                                               checked
                                                               name="format_type">
                                                        Default
                                                    </label>
                                                    <label>
                                                        <input type="radio"
                                                               value="gallery"

                                                               name="format_type">
                                                        Gallery
                                                    </label>
                                                    <label>
                                                        <input type="radio"
                                                               value="video"

                                                               name="format_type">
                                                        Video
                                                    </label>
                                                </div>


                                            </div>
                                        </div>
                                        <div class="widget meta-boxes">
                                            <div class="widget-title">
                                                <h4><label for="categories[]"
                                                           class="control-label required">Categories</label></h4>
                                            </div>
                                            <div class="widget-body">
                                                <div class="form-group form-group-no-margin ">
                                                    <div class="multi-choices-widget list-item-checkbox">
                                                        <ul>
                                                            <li value="1"
                                                            >
                                                                <label>
                                                                    <input type="checkbox"
                                                                           value="1"
                                                                           checked
                                                                           name="categories[]">
                                                                    Ecommerce
                                                                </label>

                                                            </li>
                                                            <li value="2"
                                                            >
                                                                <label>
                                                                    <input type="checkbox"
                                                                           value="2"

                                                                           name="categories[]">
                                                                    Fashion
                                                                </label>

                                                            </li>
                                                            <li value="3"
                                                            >
                                                                <label>
                                                                    <input type="checkbox"
                                                                           value="3"

                                                                           name="categories[]">
                                                                    Electronic
                                                                </label>

                                                            </li>
                                                            <li value="4"
                                                            >
                                                                <label>
                                                                    <input type="checkbox"
                                                                           value="4"

                                                                           name="categories[]">
                                                                    Commercial
                                                                </label>

                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="widget meta-boxes">
                                            <div class="widget-title">
                                                <h4><label for="image" class="control-label">Image</label></h4>
                                            </div>
                                            <div class="widget-body">
                                                <div class="image-box">
                                                    <input type="hidden" name="image" value="" class="image-data">
                                                    <div class="preview-image-wrapper ">
                                                        <img src="/vendor/core/core/base/images/placeholder.png"
                                                             alt="preview image"
                                                             class="preview_image" width="150">
                                                        <a class="btn_remove_image" title="Remove image">
                                                            <i class="fa fa-times"></i>
                                                        </a>
                                                    </div>
                                                    <div class="image-box-actions">
                                                        <a href="#" class="btn_gallery" data-result="image"
                                                           data-action="select-image">
                                                            Choose image
                                                        </a>
                                                    </div>
                                                </div>


                                            </div>
                                        </div>
                                        <div class="widget meta-boxes">
                                            <div class="widget-title">
                                                <h4><label for="tag" class="control-label">Tags</label></h4>
                                            </div>
                                            <div class="widget-body">
                                                <input class="tags" placeholder="Write some tags"
                                                       data-url="https://www.tyreexpress.ebitdit.com/admin/tags/all"
                                                       name="tag" type="text"
                                                       id="tag">
                                            </div>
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
@endsection

{{-- vendor scripts --}}
@section('vendor-scripts')

@endsection

{{-- page scripts --}}
@section('page-scripts')
    <script src="{{asset('backend/vendors/js/extensions/toastr.min.js')}}"></script>
    <script src="{{asset('vendor/laravel-filemanager/js/stand-alone-button.js')}}"></script>

    <script>
        $(document).ready(function () {
            $(document).on('click', '.add_btn', function (e) {
                e.preventDefault();
                var form = $('#edit_modal_form');
                form.find('#permission_id').val('');
                form.find('#name').val('');
            });
        });

        $('#lfm').filemanager('image');
    </script>

@endsection
