<div class="row">
    <!-- Notification Widget Starts -->
    <div class="col-lg-9 pr-2">
        <div class="card ">
            <div class="card-header border-bottom">
                <h4 class="card-title d-flex align-items-center">
                    App Details </h4>
            </div>
            <div class="card-content pr-2 pl-2 pb-2">
                <div class="form-group">
                    <div class="controls">
                        <label>Company Name</label>
                        <input type="text" id="company_name" class="form-control" name="company_name" value="{{@$team->company_name}}" placeholder="company_name" required
                               data-validation-required-message="This name field is required">
                    </div>
                </div>

                <div class="form-group">
                    <div class="controls">
                        <label>Company Licence</label>
                        <input type="text" id="licence" class="form-control" name="licence" value="{{@$team->licence}}" placeholder="licence" required
                               data-validation-required-message="This licence field is required">
                    </div>
                </div>
                <div class="form-group">
                    <div class="controls">
                        <label>Expired Date</label>
                        <fieldset class="form-group position-relative has-icon-left">
                            <input type="text" class="form-control date" name="expired_date" value="{{date('m/d/Y  ', strtotime(@$team->expired_date))}}" placeholder="Select Date">
                            <div class="form-control-position">
                                <i class='bx bx-calendar-check'></i>
                            </div>
                        </fieldset>
                    </div>
                </div>

                <div class="form-group">
                    <div class="controls form-inline">
                        <label>Licence Type</label>
                        <div class="form-group pl-1">
                            <select required name="type" id="type" class="form-control form-control-sm">
                                <option value="">Please select type</option>
                                <option value="Regular" @if (@$team->type=='Regular') selected @endif>Regular</option>
                                <option value="Extended" @if (@$team->type=='Extended') selected @endif>Extended</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="controls form-inline">
                        <label>Current Version</label>
                        <div class="form-group pl-1">
                            <input type="text" id="version" class="form-control" name="version" value="{{@$team->version}}" placeholder="version" required
                                   data-validation-required-message="This version field is required">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="controls">
                        <label>Config</label>
                        <fieldset class="form-label-group mb-0">
                            <textarea class="form-control " id="config" rows="5" required name="config">{{@$team->config}}</textarea>
                        </fieldset>
                    </div>
                </div>

                <div class="form-group">
                    <div class="controls">
                        <label>Old Config</label>
                        <fieldset class="form-label-group mb-0">
                            <textarea class="form-control " id="old_config" rows="5" required name="old_config">{{@$team->old_config}}</textarea>
                        </fieldset>
                    </div>
                </div>


                <div class="form-group">
                    <div class="controls">
                        <label>Note</label>
                        <fieldset class="form-label-group mb-0">
                            <textarea class="form-control " id="note" rows="2" required name="note">{{@$team->note}}</textarea>
                        </fieldset>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- Notification Widget Ends -->
    <!-- Task App Widget Starts -->
    <div class="col-lg-3">

        <div class="card ">
            <div class="card-header border-bottom">
                <h4 class="card-title d-flex align-items-center"> Publish</h4>
            </div>
            <div class="card-content pr-2 pl-2 pb-1 pt-1">
                <div class="pb-2">
                    <select class="form-control ui-select ui-select" id="status" name="status">
                        <option value="publish" @if (@$team->status=='publish') selected @endif>Published</option>
                        <option value="draft" @if (@$team->status=='draft') selected @endif>Draft</option>
                        <option value="pending" @if (@$team->status=='pending') selected @endif>Pending</option>
                    </select>
                </div>
                <button type="submit"  class="btn btn-info">
                    <i class="fa fa-save"></i> Save
                </button>

            </div>
        </div>

    </div>
</div>
