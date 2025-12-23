<div class="row mt-2">
<div class="col-sm-8">
<div class="card overflow-hidden">
<div class="card-body pt-0">
    <div class="pt-2">
        <div class="row">
        <div class="col-4"><h4 class="card-title mb-2 mt-3">Customer Info</h4></div>
        <div class="col-8 ms-auto"><ul class="nav nav-pills cuslists" style="float: right;"></ul></div>
        <div class="dropdown-divider"></div>
            <div class="col-md-3 mb-3">
            <div class="form-floating mb-1">
            <input type="text" class="form-control form-editable cusinfo" name="name" id="name" placeholder="Enter Name" value="" readonly>
            <label for="floatingnameInput" class="text-muted">Full Name</label>
            </div>
            </div>
            <div class="col-md-3 mb-3">
            <div class="form-floating mb-1">
            <input type="text" class="form-control form-editable" name="mobile" id="mobile" placeholder="Enter Mobile" value="{{$mobile}}" readonly>
            <label for="floatingnameInput" class="text-muted">Mobile Number</label>
            </div>
            </div>
            <div class="col-md-3 mb-3">
            <div class="form-floating mb-1">
            <input type="text" class="form-control form-editable" name="email" id="email" placeholder="Enter Email address" value="" readonly>
            <label for="floatingnameInput" class="text-muted">Email address</label>
            </div>
            </div>
            <div class="col-md-3 mb-3">
            <div class="form-floating mb-1">
            <input type="text" class="form-control form-editable" name="address" id="address" placeholder="Enter Alternate Mobile" value="">
            <label for="floatingnameInput" class="text-muted">Address</label>
            </div>
            </div>
        </div>
    </div>
</div>
</div> 
</div>
<div class="col-sm-4">

<div class="card overflow-hidden">
<div class="card-body pt-0">
<h4 class="card-title m-3">Add Enquiry <span class="badge badge-pill badge-soft-success font-size-14 me-3" style="float: right;">{{App\Details::FindProjectIngroup($ingroup)}}</span></h4>
<div class="dropdown-divider"></div>
<form method="POST" action="{{ url('/customercec/enqstore') }}" autocomplete="off">
{!! csrf_field() !!}
<div class="col-sm-12">
    <div class="pt-2"> 
        <div class="row">
            <div class="col-lg-12 mb-2 enquiry_subcategory">
                <div>
                    <label class="form-label enqsubname text-info">Select type</label>
                    <select class="form-select" id="enquiry_subcategory" name="enquiry_subcategory" onchange="subcategory(this.value)">
                        <option value="New">New</option>
                        <option value="Old">Old</option>
                    </select>
                </div>
            </div>
            <div class="col-lg-12 mb-2 enquiry_category">
                <div>
                    <label class="form-label text-info">Main Category</label>
                    <select class="form-select" id="enquiry_category" name="enquiry_category" onchange="subcategory(this.value)" required="">
                        <option value="">Select</option>
                        @foreach($enquiry_categories as $categories)
                        <option value="{{$categories->id_enquiry_category}}">{{$categories->category_name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-lg-12 mb-2 mt-1">
                <div>
                    <textarea class="form-control" type="text" name="description" placeholder="Enter Description..."></textarea>
                </div>
            </div>
            <input type="hidden" name="phone_number" value="{{$mobile}}">
            <input type="hidden" name="listid" value="{{$listid}}">
            <input type="hidden" name="leadid" value="{{$leadid}}">
            <input type="hidden" name="ingroup" value="{{$ingroup}}">
            <input type="hidden" name="agent" id="agent" value="{{$agent}}">
            <div class="col-lg-12 text-center">
                <button type="submit" class="btn btn-primary w-md mt-3">Submit</button>
            </div>
        </div>
    </div>
</div>
</form>
</div>
</div>

</div>

<div class="col-sm-8">
<div class="card overflow-hidden mt-3">
<div class="card-body pt-0">
<h4 class="card-title mb-2 mt-3">Enquiry Lists</h4>
<div class="dropdown-divider"></div>
<div class="table-responsive">
<table class="table align-middle table-striped mb-0">
<thead class="table-light">
    <tr>
        <th class="align-middle">Enq #</th>
        <th class="align-middle">Date</th>
        <th class="align-middle">Lead #</th>
        <th class="align-middle">Wip #</th>
        <th class="align-middle">Agent</th>
        <th class="align-middle">MainCategory</th>
        <th class="align-middle">SubCategory</th>
        <th class="align-middle">SubCategory2</th>
        <th class="align-middle">Description</th>
    </tr>
</thead>
<tbody class="enqhtml"></tbody>
</table>
</div>
</div>
</div>
</div>

</div>







