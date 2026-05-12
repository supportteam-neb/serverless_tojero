@extends('layouts.app')
@section('title','Assign Agreement Forms')
@section('content')
    <div class="container">
        <div class="row justify-content-center add-post">
            <div class="col-md-12">

                @if (\Session::has('success'))
                    <div class="alert alert-success">
                        <p>{{ \Session::get('success') }}</p>
                    </div>
                @endif

                <div class="card">
                    <div class="card-header" style="background: #232f3e !important;">
                        Admin Assign Agreement Form
                        <span class="float-right">
                        <a class="btn green-btn" href="{{ route('boat_order_agreement.index') }}">Assigned Agreements</a>
                    </span>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('boat_order_agreement.store') }}" method="POST">
                            @csrf

                            <!-- Agreement Forms -->
                            <div class="form-group mb-3">
                                <label><strong>Agreement Form</strong></label>
                                <select name="agreement_form_ids[]" class="form-select select2" required
                                        style="width: 100%;" data-placeholder="Select Agreement Form">
                                    <option value="">Select Agreement Form</option>
                                    @foreach($agreements as $agreement)
                                        <option value="{{ $agreement->id }}">{{ $agreement->title }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Boat Order -->
                            <div class="form-group mb-3">
                                <label>Boat Order / Hull</label>
                                <select name="boat_order_id" class="form-select select2" required
                                        style="width: 100%;" data-placeholder="Select Boat Order">
                                    <option value="">Select Boat Order / Hull</option>
                                    @foreach($boatOrders as $order)
                                        <option value="{{ $order->order_id }}">{{ $order->order_id }} - Hull: {{ $order->hull_id }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Branding -->
                            <div class="form-group mb-3">
                                <label>Branding</label>
                                <select name="branding_id" class="form-select select2" style="width: 100%;" data-placeholder="Select Branding">
                                    <option value="">Select Branding</option>
                                    @foreach($brandings as $brand)
                                        <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- User Type -->
                            <div class="form-group mb-3">
                                <label>User Type</label>
                                <select name="user_type" id="user_type" class="form-select select2" required
                                        style="width: 100%;" data-placeholder="Select User Type">
                                    <option value=""></option>
                                    <option value="dealer">Dealer</option>
                                    <option value="customer">Customer</option>
                                </select>
                            </div>





                            <!-- User Dropdown -->
                            <div class="form-group mb-3">
                                <label>User</label>
                                <select name="user_id" id="user_id" class="form-select select2" required
                                        style="width: 100%;" data-placeholder="Select User">
                                    <option value=""></option>
                                </select>
                            </div>


                            <div id="dynamicFields" class="mt-4" style="display:none;">
                                <h5>Agreement Details</h5>
                                <div id="fieldInputs"></div>
                            </div>

                            <div class="mb-3 text-center">
                            <button type="submit" class="btn green-btn">Submit</button>
                            <a class="btn red-btn" href="{{ route('boat_order_agreement.index') }}">Cancel</a>
                            </div>
                        </form>

                        <!-- PDF Preview Button -->
                        <div class="mt-3 text-center" id="pdfButtons" style="display: none;">
                            <button type="button" class="btn black-btn" id="previewBtn">Preview PDF</button>
                          {{--  <button type="button" class="btn btn-primary" id="downloadBtn">Download PDF</button>--}}
                        </div>

                        <!-- PDF Preview Modal -->
                        <div class="modal fade" id="pdfModal" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-xl" style="max-width: 90%;">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Agreement Form Preview</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <iframe id="pdfPreview" style="width:100%; height:80vh;" frameborder="0"></iframe>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/dompurify@2.5.3/dist/purify.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>


    <script>
        $(document).ready(function() {
            let pdfBlobUrl = null;

            // Initialize Select2
            $('.select2').select2({ width: '100%', placeholder: function(){ return $(this).data('placeholder'); } });

            // Load users based on type
            $('#user_type').change(function() {
                let type = $(this).val();
                $('#user_id').empty().append('<option value=""></option>');
                if(type){
                    $.get('{{ route("boat_order_agreement.getUsers") }}', {type:type}, function(data){
                        $.each(data, function(key, user){
                            $('#user_id').append('<option value="'+user.id+'">'+user.name+'</option>');
                        });
                    });
                }
                checkRequiredFields();
            });

            // Show PDF buttons only when all required fields selected
            $('select[name="agreement_form_ids[]"], select[name="boat_order_id"], #user_type, #user_id')
                .change(checkRequiredFields);

            function checkRequiredFields() {
                let agreementId = $('select[name="agreement_form_ids[]"]').val();
                let boatOrder = $('select[name="boat_order_id"]').val();
                let userType = $('#user_type').val();
                let user = $('#user_id').val();

                if(agreementId && boatOrder && userType && user){
                    $('#pdfButtons').show();
                } else {
                    $('#pdfButtons').hide();
                    pdfBlobUrl = null;
                    $('#pdfPreview').attr('src','');
                }
            }

            // Preview PDF in modal
            $('#previewBtn').click(function(){
                let agreementId = $('select[name="agreement_form_ids[]"]').val();
                let boatOrderId = $('select[name="boat_order_id"]').val();
                let userType = $('#user_type').val();
                let userId = $('#user_id').val();

                if(!agreementId || !boatOrderId || !userType || !userId) return;

                $.get('/boat-order-agreement/agreement/html/' + agreementId, function(data){
                    generatePDF(data.html_content, function(blobUrl){
                        pdfBlobUrl = blobUrl;
                        $('#pdfPreview').attr('src', blobUrl);
                        $('#pdfModal').modal('show');
                    });
                });
            });

            // Download PDF
            $('#downloadBtn').click(function(){
                if(!pdfBlobUrl){
                    alert('Please select all required fields to generate the PDF!');
                    return;
                }
                const link = document.createElement('a');
                link.href = pdfBlobUrl;
                link.download = 'AgreementForm.pdf';
                link.click();
            });

            // PDF generation function using jsPDF + html2canvas
            function generatePDF(htmlContent, callback){
                const { jsPDF } = window.jspdf;
                const doc = new jsPDF('p', 'pt', 'a4');
                const pdfWidth = doc.internal.pageSize.getWidth() - 40; // 20pt margin each side
                const pdfHeight = doc.internal.pageSize.getHeight() - 40;

                // Create a hidden container in the body
                let hiddenDiv = document.createElement('div');
                hiddenDiv.style.position = 'fixed';
                hiddenDiv.style.top = '-9999px';
                hiddenDiv.style.left = '-9999px';
                hiddenDiv.style.width = pdfWidth + 'pt';
                hiddenDiv.style.background = '#fff';
                hiddenDiv.innerHTML = htmlContent;
                document.body.appendChild(hiddenDiv);

                html2canvas(hiddenDiv, { scale: 2 }).then(function(canvas){
                    const imgData = canvas.toDataURL('image/png');
                    const imgProps = doc.getImageProperties(imgData);
                    const pdfImgHeight = (imgProps.height * pdfWidth) / imgProps.width;

                    let heightLeft = pdfImgHeight;
                    let position = 20;

                    doc.addImage(imgData, 'PNG', 20, position, pdfWidth, pdfImgHeight);
                    heightLeft -= pdfHeight;

                    while(heightLeft > 0){
                        position = heightLeft - pdfImgHeight + 20;
                        doc.addPage();
                        doc.addImage(imgData, 'PNG', 20, position, pdfWidth, pdfImgHeight);
                        heightLeft -= pdfHeight;
                    }

                    // Clean up hidden div
                    document.body.removeChild(hiddenDiv);

                    callback(doc.output('bloburl'));
                }).catch(function(err){
                    document.body.removeChild(hiddenDiv);
                    alert('Error generating PDF: ' + err);
                });
            }


            $('select[name="agreement_form_ids[]"]').change(function () {
                let formId = $(this).val();
                $('#fieldInputs').empty();
                $('#dynamicFields').hide();

                if (!formId) return;

                $.get('/agreement-forms/' + formId + '/fields', function (fields) {
                    if (!fields.length) return;

                    $('#dynamicFields').show();

                    fields.forEach(field => {
                        $('#fieldInputs').append(`
                <div class="form-group mb-3">
                    <label>${field.label}</label>
                    <input type="text"
                           name="fields[${field.id}]"
                           class="form-control"
                           placeholder="Enter ${field.label}">
                </div>
            `);
                    });
                });
            });



        });
    </script>

@endsection
