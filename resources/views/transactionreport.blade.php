@extends('layout.app')

@section('content')
    <div class="modal fade" id="modalTransactionDetail" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Transaction Detail</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body m-3">
                    <form>
                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Trace Code</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="Trace Code" name="dtlTraceCode" id="dtlTraceCode" disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Date and Time</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="" name="dtlDateTime" id="dtlDateTime" disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Product ID</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="" name="dtlProductID" id="dtlProductID" disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Acc. Number 01</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="" name="dtlAccNumber01" id="dtlAccNumber01" disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Acc. Number 02</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="" name="dtlAccNumber02" id="dtlAccNumber02" disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Acc. Number 03</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="" name="dtlAccNumber03" id="dtlAccNumber03" disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Reference Code</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="" name="dtlReferenceCode" id="dtlReferenceCode" disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Ref. 01</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="" name="dtlRef01" id="dtlRef01" disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Ref. 02</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="" name="dtlRef02" id="dtlRef02" disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Ref. 03</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="" name="dtlRef03" id="dtlRef03" disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Transaction Type</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="" name="dtlTransactionType" id="dtlTransactionType" disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Transaction Status</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="" name="dtlTransactionStatus" id="dtlTransactionStatus" disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Client</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="" name="dtlClientName" id="dtlClientName" disabled>
                            </div>
                        </div>

                        <div id="accordion">
                            <div class="card">
                                <div class="card-header" id="headingFinance">
                                    <h5 class="mb-0">
                                        <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseFinance" aria-expanded="true" aria-controls="collapseFinance" id="btnCollapseFinance">
                                            Detail Finance Data
                                        </button>
                                    </h5>
                                </div>

                                <div id="collapseFinance" class="collapse show" aria-labelledby="headingFinance" data-parent="#accordion">
                                    <div class="card-body">

                                        <div id="prepaidPart">
                                            <div class="form-group row">
                                                <label class="col-form-label col-sm-4 text-sm-right">Client Price</label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" placeholder="" name="dtlPrepaidClientPrice" id="dtlPrepaidClientPrice" disabled>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="col-form-label col-sm-4 text-sm-right">Vendor Price - Setup</label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" placeholder="" name="dtlVendorPriceSetup" id="dtlVendorPriceSetup" disabled>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="col-form-label col-sm-4 text-sm-right">Vendor Price - Real</label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" placeholder="" name="dtlVendorPriceReal" id="dtlVendorPriceReal" disabled>
                                                </div>
                                            </div>
                                        </div>

                                        <div id="postpaidPart">
                                            <div class="form-group row">
                                                <label class="col-form-label col-sm-4 text-sm-right">Billing Period</label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" placeholder="" name="dtlBillingPeriod" id="dtlBillingPeriod" disabled>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="col-form-label col-sm-4 text-sm-right">Nominal</label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" placeholder="" name="dtlPostpaidNominal" id="dtlPostpaidNominal" disabled>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="col-form-label col-sm-4 text-sm-right">Total End User Admin Fee</label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" placeholder="" name="dtlPostpaidEUAdminFee" id="dtlPostpaidEUAdminFee" disabled>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="col-form-label col-sm-4 text-sm-right">Total Penalty</label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" placeholder="" name="dtlPostpaidEUPenalty" id="dtlPostpaidEUPenalty" disabled>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="col-form-label col-sm-4 text-sm-right">Total Admin Fee From Vendor</label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" placeholder="" name="dtlPostpaidVendorAdminFee" id="dtlPostpaidVendorAdminFee" disabled>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="col-form-label col-sm-4 text-sm-right">Admin Fee Share From Vendor</label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" placeholder="" name="dtlPostpaidAdminFeeShareFromVendor" id="dtlPostpaidAdminFeeShareFromVendor" disabled>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="col-form-label col-sm-4 text-sm-right">Admin Fee Share To Client</label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" placeholder="" name="dtlPostpaidAdminFeeShareToClient" id="dtlPostpaidAdminFeeShareToClient" disabled>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="col-form-label col-sm-4 text-sm-right">PPH</label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" placeholder="" name="dtlPostpaidPPH" id="dtlPostpaidPPH" disabled>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="col-form-label col-sm-4 text-sm-right">PPN</label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" placeholder="" name="dtlPostpaidPPN" id="dtlPostpaidPPN" disabled>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="form-group row">
                                            <label class="col-form-label col-sm-4 text-sm-right">Other Fee</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" placeholder="" name="dtlOtherFee" id="dtlOtherFee" disabled>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-form-label col-sm-4 text-sm-right">Margin</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" placeholder="" name="dtlMargin" id="dtlMargin" disabled>
                                            </div>
                                        </div>

                                        <hr class="my-4" />

                                        <div class="form-group row">
                                            <label class="col-form-label col-sm-4 text-sm-right">Previous Balance</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" placeholder="" name="dtlPrevBalance" id="dtlPrevBalance" disabled>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-form-label col-sm-4 text-sm-right">Balance Deduction</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" placeholder="" name="dtlBalanceDeduction" id="dtlBalanceDeduction" disabled>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-form-label col-sm-4 text-sm-right">After Balance</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" placeholder="" name="dtlAfterBalance" id="dtlAfterBalance" disabled>
                                            </div>
                                        </div>

                                        <hr class="my-4" />

                                        <div class="form-group row">
                                            <label class="col-form-label col-sm-6 text-sm-right"></label>
                                            <div class="custom-control custom-switch col-sm-6">
                                                <input type="checkbox" class="custom-control-input" disabled id="dtlIsRefunded" disabled>
                                                <label class="custom-control-label" for="dtlIsRefunded">IS REFUNDED</label>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-form-label col-sm-4 text-sm-right">Refunding Trace Code</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" placeholder="" name="dtlRefundingTraceCode" id="dtlRefundingTraceCode" disabled>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-header" id="headingTechnical">
                                    <h5 class="mb-0">
                                        <button class="btn btn-link"  type="button" data-toggle="collapse" data-target="#collapseTechnical" aria-expanded="true" aria-controls="collapseTechnical" id="btnCollapseTechnical">
                                            Detail Technical Data
                                        </button>
                                    </h5>
                                </div>

                                <div id="collapseTechnical" class="collapse hidden" aria-labelledby="headingTechnical" data-parent="#accordion">
                                    <div class="card-body">
                                        <div class="form-group row">
                                            <label class="col-form-label col-sm-4 text-sm-right">Incoming Date Time</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" placeholder="" name="dtlIncomingDateTime" id="dtlIncomingDateTime" disabled>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-form-label col-sm-4 text-sm-right">Origin IP Address</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" placeholder="" name="dtlOriginIPAddress" id="dtlOriginIPAddress" disabled>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-form-label col-sm-4 text-sm-right">API Username</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" placeholder="" name="dtlAPIUserName" id="dtlAPIUserName" disabled>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-form-label col-sm-4 text-sm-right">Incoming Request</label>
                                            <div class="col-sm-8">
                                                <textarea class="form-control" rows="10" placeholder="" name="dtlIncomingRequest" id="dtlIncomingRequest" disabled></textarea>
                                            </div>
                                        </div>

                                        <hr class="my-4" />

                                        <div class="form-group row">
                                            <label class="col-form-label col-sm-4 text-sm-right">Vendor ID</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" placeholder="" name="dtlVendorID" id="dtlVendorID" disabled>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-form-label col-sm-4 text-sm-right">Vendor Name</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" placeholder="" name="dtlVendorName" id="dtlVendorName" disabled>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-form-label col-sm-4 text-sm-right">Vendor Hit Date Time</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" placeholder="" name="dtlVendorHitDateTime" id="dtlVendorHitDateTime" disabled>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-form-label col-sm-4 text-sm-right">Vendor Hit (HTTP) Status</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" placeholder="" name="dtlVendorHitHTTPStatus" id="dtlVendorHitHTTPStatus" disabled>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-form-label col-sm-4 text-sm-right">Vendor Request</label>
                                            <div class="col-sm-8">
                                                <textarea class="form-control" rows="10" placeholder="" name="dtlVendorRequest" id="dtlVendorRequest" disabled></textarea>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-form-label col-sm-4 text-sm-right">Vendor Response</label>
                                            <div class="col-sm-8">
                                                <textarea class="form-control" rows="10" placeholder="" name="dtlVendorResponse" id="dtlVendorResponse" disabled></textarea>
                                            </div>
                                        </div>

                                        <hr class="my-4" />

                                        <div class="form-group row">
                                            <label class="col-form-label col-sm-4 text-sm-right">Client Resp. Date Time</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" placeholder="" name="dtlClientRespDateTime" id="dtlClientRespDateTime" disabled>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-form-label col-sm-4 text-sm-right">Client Response</label>
                                            <div class="col-sm-8">
                                                <textarea class="form-control" rows="10" placeholder="" name="dtlClientResponse" id="dtlClientResponse" disabled></textarea>
                                            </div>
                                        </div>

                                        <hr class="my-4" />

                                        <div class="form-group row">
                                            <label class="col-form-label col-sm-4 text-sm-right">Vendor CB. Date Time</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" placeholder="" name="dtlVendorCallbackDateTime" id="dtlVendorCallbackDateTime" disabled>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-form-label col-sm-4 text-sm-right">Vendor Callback</label>
                                            <div class="col-sm-8">
                                                <textarea class="form-control" rows="10" placeholder="" name="dtlVendorCallback" id="dtlVendorCallback" disabled></textarea>
                                            </div>
                                        </div>

                                        <hr class="my-4" />

                                        <div class="form-group row">
                                            <label class="col-form-label col-sm-6 text-sm-right"></label>
                                            <div class="custom-control custom-switch col-sm-6">
                                                <input type="checkbox" class="custom-control-input" disabled id="dtlIsCallbackRequired" disabled>
                                                <label class="custom-control-label" for="dtlIsCallbackRequired">IS CALLBACK REQUIRED</label>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-form-label col-sm-4 text-sm-right">Client CB. Date Time</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" placeholder="" name="dtlClientCallbackDateTime" id="dtlClientCallbackDateTime" disabled>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-form-label col-sm-4 text-sm-right">Client CB. URL</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" placeholder="" name="dtlClientCallbackURL" id="dtlClientCallbackURL" disabled>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-form-label col-sm-4 text-sm-right">Client CB. Response</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" placeholder="" name="dtlClientCallbackStatus" id="dtlClientCallbackStatus" disabled>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-form-label col-sm-4 text-sm-right">Vendor Callback</label>
                                            <div class="col-sm-8">
                                                <textarea class="form-control" rows="10" placeholder="" name="dtlClientCallback" id="dtlClientCallback" disabled></textarea>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>


                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalTransactionPushStatus" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Re-Push Status Client</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body m-3">
                    <form>
                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Trace Code</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="Trace Code" name="pushTraceCode" id="pushTraceCode" disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Date and Time</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="" name="pushDateTime" id="pushDateTime" disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Product ID</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="" name="pushProductID" id="pushProductID" disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Acc. Number 01</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="" name="pushAccNumber01" id="pushAccNumber01" disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Acc. Number 02</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="" name="pushAccNumber02" id="pushAccNumber02" disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Acc. Number 03</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="" name="pushAccNumber03" id="pushAccNumber03" disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Reference Code</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="" name="pushReferenceCode" id="pushReferenceCode" disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Ref. 01</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="" name="pushRef01" id="pushRef01" disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Ref. 02</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="" name="pushRef02" id="pushRef02" disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Ref. 03</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="" name="pushRef03" id="pushRef03" disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Transaction Type</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="" name="pushTransactionType" id="pushTransactionType" disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Transaction Status</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="" name="pushTransactionStatus" id="pushTransactionStatus" disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Client</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="" name="pushClientName" id="pushClientName" disabled>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-success" data-dismiss="modal" id="btnPushCallBack">Push Callback</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalTransactionHehehe" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Hehehe Transaction Data</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body m-3">
                    <form>
                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Trace Code</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="Trace Code" name="heheTraceCode" id="heheTraceCode" disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Date and Time</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="" name="heheDateTime" id="heheDateTime" disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Product ID</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="" name="heheProductID" id="heheProductID" disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Acc. Number 01</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="" name="heheAccNumber01" id="heheAccNumber01" disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Acc. Number 02</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="" name="heheAccNumber02" id="heheAccNumber02" disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Acc. Number 03</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="" name="heheAccNumber03" id="heheAccNumber03" disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Reference Code</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="" name="heheReferenceCode" id="heheReferenceCode" disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Serial Number</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="" name="heheSerialNumber" id="heheSerialNumber">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-sm-4 text-sm-right">Transaction Status</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" placeholder="" name="heheTransactionStatus" id="heheTransactionStatus">
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-success" data-dismiss="modal" id="btnHehehe">Hehe Transaction</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-12 col-lg-9 col-xl-10 pl-lg-4">
        <div class="row">
            <div class="col-12 col-xl-12 d-flex">
                <div class="card flex-fill w-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Search Report</h5>
                    </div>
                    <div class="card-body" align="right">
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group row">
                                    <label for="clientId" class="col-sm-4 col-form-label">Client</label>
                                    <div class="col-sm-8">
                                        <select class="form-control pull-right" id="clientId">
                                            @if(Auth::user()->privilege === 'ROOT' || Auth::user()->privilege === 'ADMIN' ||
                                            Auth::user()->privilege === 'FINANCE' || Auth::user()->privilege === 'REPORT')
                                                <option value="ALL" selected>ALL</option>
                                            @endif

                                            @if(isset($clientData))
                                                <?php
                                                    $counter = 0;
                                                ?>
                                                @foreach($clientData as $data)
                                                        @if(Auth::user()->privilege === 'ROOT' || Auth::user()->privilege === 'ADMIN' ||
                                                            Auth::user()->privilege === 'FINANCE' || Auth::user()->privilege === 'REPORT')
                                                            @if($counter === 0)
                                                                <option value="{{ $data->client_id }}">{{ $data->client_name }}</option>
                                                            @else
                                                                <option value="{{ $data->client_id }}">{{ $data->client_name }}</option>
                                                            @endif
                                                        @else
                                                            @if($counter === 0)
                                                                <option value="{{ $data->client_id }}" selected>{{ $data->client_name }}</option>
                                                            @else
                                                                <option value="{{ $data->client_id }}">{{ $data->client_name }}</option>
                                                            @endif
                                                        @endif
                                                    <?php
                                                        $counter = $counter + 1;
                                                    ?>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="trxDate" class="col-sm-4 col-form-label">Transaction Date</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control pull-right" id="trxDate">
                                        <input type="hidden" name="start_date" id="start_date" />
                                        <input type="hidden" name="end_date" id="end_date" />
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="searchCategory" class="col-sm-4 col-form-label">Search Category</label>
                                    <div class="col-sm-8">
                                        <select class="form-control pull-right" id="searchCategory">
                                            <option value="accNumber">Acc. Number</option>
                                            <option value="traceCode" selected>Trace Code</option>
                                            <option value="referenceCode">Reference Code</option>
                                            <option value="productCode">Product Code</option>
                                            <option value="statusCode">Status Code</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="searchKeyword" class="col-sm-4 col-form-label">Search Keyword</label>
                                    <div class="col-sm-8" id="input-text">
                                        <input type="text" class="form-control pull-right" id="searchKeyword">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">Trx. Code</label>
                                    <div class="col-sm-8 text-left">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input trx-code-filter" id="trxCodePostpaidInquiry" value="pasti-inquiry" checked>
                                            <label class="custom-control-label" for="trxCodePostpaidInquiry">POSTPAID INQUIRY</label>
                                        </div>
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input trx-code-filter" id="trxCodePostpaidPayment" value="pasti-pembayaran" checked>
                                            <label class="custom-control-label" for="trxCodePostpaidPayment">POSTPAID PAYMENT</label>
                                        </div>
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input trx-code-filter" id="trxCodePrepaidInquiry" value="pasti-prabayar:inquiry" checked>
                                            <label class="custom-control-label" for="trxCodePrepaidInquiry">PREPAID INQUIRY</label>
                                        </div>
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input trx-code-filter" id="trxCodePrepaidPurchase" value="pasti-prabayar:purchase" checked>
                                            <label class="custom-control-label" for="trxCodePrepaidPurchase">PREPAID PURCHASE</label>
                                        </div>
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input trx-code-filter" id="trxCodeRefund" value="REFUND">
                                            <label class="custom-control-label" for="trxCodeRefund">REFUND</label>
                                        </div>
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input trx-code-filter" id="trxCodeCheckStatus" value="pasti-cek-status">
                                            <label class="custom-control-label" for="trxCodeCheckStatus">CHECK STATUS</label>
                                        </div>
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input trx-code-filter" id="trxCodeCheckBalance" value="pasti-cek-balance">
                                            <label class="custom-control-label" for="trxCodeCheckBalance">CHECK BALANCE</label>
                                        </div>
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input trx-code-filter" id="trxCodeTopUp" value="TOP_UP">
                                            <label class="custom-control-label" for="trxCodeTopUp">TOPUP</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 clearfix">
                                <button class="btn btn-primary" id="btnExportToCSV" name="btnExportToCSV">Export to CSV</button>&nbsp;
                                <button type="submit" class="btn btn-info float-right" id="btnView"><i class="fa fa-search"></i> View</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 col-xl-12 d-flex">
                <div class="card flex-fill w-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Transaction</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="table-responsive">
                                <table id="tableView" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                                    <thead>
                                    <tr>
                                        <th style="text-align: center">Date Time</th>
                                        <th style="text-align: center">Trace Code</th>
                                        <th style="text-align: center">Client</th>
                                        <th style="text-align: center">Product</th>
                                        <th style="text-align: center">Trx. Code</th>
                                        <th style="text-align: center">Acc. Number</th>
                                        <th style="text-align: center">Status</th>

                                        <th style="text-align: center">Before Balance</th>
                                        <th style="text-align: center">Deduction</th>
                                        <th style="text-align: center">After Balance</th>

                                        <th style="text-align: center">Serial Number</th>

                                        <th style="text-align: center">Reference Code</th>
                                        <th style="text-align: center">Ref 1</th>
                                        <th style="text-align: center">Ref 2</th>
                                        <th style="text-align: center">Ref 3</th>

                                        <th style="text-align: center">Prepaid Price</th>

                                        <th style="text-align: center">Postpaid Nominal</th>
                                        <th style="text-align: center">Postpaid Admin Fee</th>
                                    </tr>
                                    </thead>
                                    <tbody style="font-size: 12px">
                                    </tbody>
                                    <tfoot>
                                    <tr>
                                        <th style="text-align: center">Date Time</th>
                                        <th style="text-align: center">Trace Code</th>
                                        <th style="text-align: center">Client</th>
                                        <th style="text-align: center">Product</th>
                                        <th style="text-align: center">Trx. Code</th>
                                        <th style="text-align: center">Acc. Number</th>
                                        <th style="text-align: center">Status</th>

                                        <th style="text-align: center">Before Balance</th>
                                        <th style="text-align: center">Deduction</th>
                                        <th style="text-align: center">After Balance</th>

                                        <th style="text-align: center">Serial Number</th>

                                        <th style="text-align: center">Reference Code</th>
                                        <th style="text-align: center">Ref 1</th>
                                        <th style="text-align: center">Ref 2</th>
                                        <th style="text-align: center">Ref 3</th>

                                        <th style="text-align: center">Prepaid Price</th>

                                        <th style="text-align: center">Postpaid Nominal</th>
                                        <th style="text-align: center">Postpaid Admin Fee</th>
                                    </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection()

@section('jscript')
    <script>
        $(document).ready(function () {
            function getSelectedTrxCodeFilters() {
                let selected = $('.trx-code-filter:checked').map(function () {
                    return $(this).val()
                }).get()

                if (selected.length === 0) {
                    return ['__none__']
                }

                return selected
            }

            let defaultStartDate = moment().startOf('day')
            let defaultEndDate = moment().endOf('day')
            $('#start_date').val(defaultStartDate.format('YYYY-MM-DD HH:mm:ss'))
            $('#end_date').val(defaultEndDate.format('YYYY-MM-DD HH:mm:ss'))

            let tableView = $('#tableView').DataTable({
                    processing: true,
                    serverSide: true,
                    searching: false,
                    ordering: false,
                    deferRender: true,
                    pageLength: 200,
                    lengthMenu: [[10, 25, 50, 100, 200], [10, 25, 50, 100, 200]],
                    ajax: {
                        url: "/tblTransaction",
                        data: function (d) {
                            d.clientId = $('#clientId').val()
                            d.dateRange = $('#trxDate').val()
                            d.searchKeyword = $('#searchKeyword').val()
                            d.searchCategory = $('#searchCategory').val()
                            d.startDate = $('#start_date').val()
                            d.endDate = $('#end_date').val()
                            d.trxCodeFilters = getSelectedTrxCodeFilters()
                        }
                    },
                    columns: [
                        { data: 'trx_datetime', name: 'Date Time'},
                        { data: 'tracecode', name: 'Trace Code'},
                        { data: 'client_name', name: 'Client Name'},
                        { data: 'product_code', name: 'Product'},
                        { data: 'transaction_code', name: 'Trx. Code'},
                        { data: 'acc_number', name: 'Acc. Number'},
                        { data: 'status_name', name: 'Status'},
                        { data: 'before_balance', name: 'Before Balance'},
                        { data: 'deduction', name: 'Deduction'},
                        { data: 'after_balance', name: 'After Balance'},
                        { data: 'serial_number', name: 'Serial Number'},
                        { data: 'reference_code', name: 'Reference Code'},
                        { data: 'ref01', name: 'Ref 1'},
                        { data: 'ref02', name: 'Ref 2'},
                        { data: 'ref03', name: 'Ref 3'},
                        { data: 'prepaid_client_price', name: 'Prepaid Price'},
                        { data: 'postpaid_nominal', name: 'Postpaid Nominal'},
                        { data: 'postpaid_adminfee_total_to_enduser', name: 'Postpaid Admin Fee'},
                    ],
                    columnDefs: [
                        { "targets": [0, 1, 2, 4, 6], "className": "text-center"},
                        { "targets": [7, 8, 9, 15, 16, 17], "className": "text-right"}
                    ]
                }
            )

            $('#btnView').on('click', function () {
                tableView.ajax.reload()
            })

            $('#trxDate').daterangepicker({
                opens: 'left',
                startDate: defaultStartDate,
                endDate: defaultEndDate,
                timePicker: true,
                timePicker24Hour: true,
                timePickerSeconds: true,
                timePickerIncrement: 1,
                locale: {
                    format: 'YYYY-MM-DD HH:mm:ss'
                }
            }, function(start, end, label) {
                $('#start_date').val(start.format('YYYY-MM-DD HH:mm:ss'));
                $('#end_date').val(end.format('YYYY-MM-DD HH:mm:ss'));
            });

            $('#btnExportToCSV').on('click', function() {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                })

                let formData = new FormData()
                formData.append('clientId', $('#clientId').val())
                formData.append('trxDate', $('#trxDate').val())
                formData.append('searchCategory', $('#searchCategory').val())
                formData.append('searchKeyword', $('#searchKeyword').val())
                formData.append('trxCodeFilters', JSON.stringify(getSelectedTrxCodeFilters()))
                formData.append('startDate', $('#start_date').val())
                formData.append('endDate', $('#end_date').val())

                let $btnExport = $('#btnExportToCSV')
                if ($btnExport.prop('disabled')) { return }
                $btnExport.data('label', $btnExport.html())
                    .prop('disabled', true)
                    .html('<span class="pt-btn-spinner" aria-hidden="true"></span> Exporting…')

                function exportFailed() {
                    ptToast({
                        type: 'error',
                        title: 'Export failed',
                        message: 'Failed to generate CSV report file. Please try again.',
                        duration: 0
                    })
                }

                $.ajax({
                    type: 'POST',
                    url: '/doExportCSV',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(dataX) {
                        if (dataX == '0') {
                            ptToast({
                                type: 'success',
                                title: 'Export started',
                                html: 'Exporting report to CSV is in progress. Please check in menu ' +
                                      '<a href="/transactioncsv">Transaction &rsaquo; Generated Report CSV</a> later.',
                                duration: 12000
                            })
                        } else {
                            exportFailed()
                        }
                    },
                    error: function(xhr) {
                        // 401/419 = session ended; the layout's session guard redirects to login.
                        if (xhr.status !== 401 && xhr.status !== 419) { exportFailed() }
                    },
                    complete: function() {
                        $btnExport.prop('disabled', false).html($btnExport.data('label'))
                    }
                })
            })

            $('#searchCategory').change(function() {
                if ($('#searchCategory').val() === "statusCode") {
                    changeToSelect()
                } else {
                    changeToText()
                }
            })

            function changeToText() {
                var obj = document.getElementById('searchKeyword')
                document.getElementById('input-text').removeChild(obj)
                var element = document.createElement('input')
                element.setAttribute('type', 'text')
                element.setAttribute('class', 'form-control pull-right')
                element.setAttribute('id', 'searchKeyword')
                document.getElementById('input-text').appendChild(element)
            }
            function changeToSelect() {
                var obj = document.getElementById('searchKeyword')
                document.getElementById('input-text').removeChild(obj)
                var element = document.createElement('select')
                element.setAttribute('class', 'form-control pull-right')
                element.setAttribute('id', 'searchKeyword')
                document.getElementById('input-text').appendChild(element)

                var select = document.getElementById('searchKeyword')
                select.add(new Option("000 TRANSAKSI SUKSES", "000"))
                select.add(new Option("002 TRANSAKSI PENDING", "002"))
                select.add(new Option("200 GAGAL, PRODUK TIDAK TERSEDIA", "200"))
                select.add(new Option("201 GAGAL (201)", "201"))
                select.add(new Option("202 GAGAL, GANGGUAN SERVER", "202"))
                select.add(new Option("203 GAGAL, SALDO HABIS", "203"))
                select.add(new Option("204 GAGAL, NOMOR TUJUAN TOP UP TIDAK VALID", "204"))
                select.add(new Option("205 GAGAL, KODE PRODUK SALAH", "205"))
                select.add(new Option("206 GAGAL, FORMAT REQUEST SALAH", "206"))
                select.add(new Option("207 GAGAL, USERNAME, PIN ATAU SIGNATURE SALAH", "207"))
                select.add(new Option("208 GAGAL, DUPLIKASI TRANSAKSI", "208"))
                select.add(new Option("211 GAGAL, GAGAL, SIGNATURE SALAH", "211"))
                select.add(new Option("212 GAGAL, GAGAL, IP ADDRESS TIDAK TERDAFTAR", "212"))
                select.add(new Option("233 GAGAL, GAGAL, NO TUJUAN TELAH MELAMPAUI BATAS BILL", "233"))
                select.add(new Option("234 TRANSAKSI DIGAGALKAN", "234"))
                select.add(new Option("224 GAGAL, KONSUMEN DIBLOKIR. SILAHKAN HUBUNGI PLN.", "224"))
                select.add(new Option("225 GAGAL, TOTAL KWH MELEBIHI BATAS.", "225"))
                select.add(new Option("240 GAGAL (240)", "240"))
                select.add(new Option("241 GAGAL, TRANSACTION CODE SALAH", "241"))
                select.add(new Option("400 GAGAL, TAGIHAN BELUM TERSEDIA SAAT INI", "400"))
                select.add(new Option("401 GAGAL, INQUIRY TIDAK VALID ATAU SUDAH DIBAYAR", "401"))
                select.add(new Option("402 GAGAL, DATA PEMBAYARAN BERBEDA DENGAN INQUIRY", "402"))
                select.add(new Option("403 GAGAL, INQUIRY SUDAH EXPIRED", "403"))
                select.add(new Option("404 GAGAL, GAGAL, TAGIHAN ATAU DATA PELANGGAN SALAH/TIDAK DIT", "404"))
                select.add(new Option("405 GAGAL, GAGAL, BELUM DILAKUKAN INQUIRY", "405"))
                select.add(new Option("500 GAGAL, NO TUJUAN DALAM BLACKLIST", "500"))
            }
        })

    </script>
@endsection

