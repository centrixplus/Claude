<?php

/*
|--------------------------------------------------------------------------
| Application Routes
|-------------------------------------------------------------------------- 
|
| Here is where you can register all of the routes for an application.
| It's a breeze. Simply tell Laravel the URIs it should respond to
| and give it the controller to call when that URI is requested.
|
*/
Route::group(['middleware' => 'web'], function () {
	Route::get('/customercec/{mobile}/{ingroup}/{list}/{lead}/{agent}','CustomerController@index');
	Route::post('/customercec/enqstore','CustomerController@store'); 
	Route::get('/getenquiries/{mobile}','CustomerController@getenquiries');
	Route::get('/customersearch/{mobile}/{ingroup}/{list}/{lead}/{agent}','CustomerController@customersearch');


	Route::get('/agent_schedulelists','CustomerController@agentsch');
	Route::get('/agent_schedulelists/{fdate}/{tdate}/{user}','CustomerController@agentsch');

	Route::get('/project_add','EnquiryController@projectadd');
	Route::post('/project_store','EnquiryController@projectstore');
	Route::get('/changestatusproject/{id}/{status}','EnquiryController@changestatus')->name('leadstatus');

	Route::get('/enqtest','EnquiryController@enqtest');
});
 
Route::group(['middleware' => 'auth'], function () {
 
	Route::get('/','DashboardController@index')->name('dashboard');
	Route::get('/dashboard','DashboardController@index')->name('dashboard');
	Route::get('/dashboard/{fdate}/{tdate}','DashboardController@index')->name('dashboard');
	Route::get('/list/dashboard','DashboardController@listdashboard')->name('listdashboard');
	Route::get('/list/dashboard/{fdate}/{tdate}/{list}/{datetype}','DashboardController@listdashboard')->name('listdashboard');
	Route::get('/realtime/dashboard','DashboardController@realtime')->name('realtime');
	Route::get('/setting','DashboardController@setting')->name('setting');
	Route::post('/settingstore','DashboardController@settingstore');
	Route::get('/projectdashboard','DashboardController@projectdashboard')->name('projectdashboard');


	Route::get('/getnetmissed/{fdate}/{tdate}','DashboardController@getnetmissed');
	Route::get('/gettopagents/{fdate}/{tdate}','DashboardController@gettopagents');
	Route::get('/getlistdetails/{id}/{fdate}/{tdate}','DashboardController@getlistdetails');
	Route::get('/getoutboundsummary/{fdate}/{tdate}','DashboardController@getoutboundsummary');
	Route::get('/getlivaeagents','DashboardController@getlivaeagents');
	Route::get('/getingroupstats/{fdate}/{tdate}','DashboardController@getingroupstats');
	Route::get('/getliveproject/{key}','DashboardController@getliveproject');

	Route::get('/exportlists/{id}/{fdate}/{tdate}','DashboardController@exportlists');
	Route::get('/exportlists/{id}/{fdate}/{tdate}/{datetype}','DashboardController@exportlists');
	Route::get('/exportoutbounds/{status}/{fdate}/{tdate}','DashboardController@exportoutbounds');
	Route::get('/exportenquiries/{idval}/{fdate}/{tdate}','DashboardController@exportenquiries');

	Route::get('/enquiries','EnquiryController@index')->name('enquiries');
	Route::get('/enquiries/{fdate}/{tdate}/{list}/{category}/{project}','EnquiryController@index')->name('enquiries');
	Route::get('/blocklist','EnquiryController@block')->name('blocklist');
	Route::get('/blocklist/{fdate}/{tdate}','EnquiryController@block')->name('blocklist');
	Route::get('/blocklistdelete/{id}','EnquiryController@removeblock')->name('blocklist');
	Route::get('/wipdetails','EnquiryController@wip')->name('wipdetails');
	Route::get('/wipdetails/{fdate}/{tdate}/{list}','EnquiryController@wip')->name('wipdetails');

	Route::get('/appointments','EnquiryController@appointments')->name('appointments');
	Route::get('/appointments/{fdate}/{tdate}','EnquiryController@appointments')->name('appointments');

	Route::get('/outbounds','CallLogController@outbound')->name('outbounds');
	Route::get('/outbounds/{fdate}/{tdate}/{phone}/{campaign}','CallLogController@outbound')->name('outbounds');
	Route::get('/inbounds','CallLogController@inbound')->name('inbounds');
	Route::get('/inbounds/{fdate}/{tdate}/{phone}/{campaign}','CallLogController@inbound')->name('inbounds');
	Route::get('/missedcalls','CallLogController@missed')->name('missed');
	Route::get('/missedcalls/{fdate}/{tdate}/{phone}/{campaign}/{type}/{upload}','CallLogController@missed')->name('missed');
	Route::get("/newmissedcalls","CallLogController@newmissed")->name("newmissed");
	Route::get("/newmissedcalls/{fdate}/{tdate}/{phone}/{campaign}/{type}/{upload}","CallLogController@newmissed")->name("newmissed");

	Route::get('/outrecords','RecordController@outbound')->name('outrecords');
	Route::get('/outrecords/{fdate}/{tdate}/{phone}/{campaign}','RecordController@outbound')->name('outrecords');
	Route::get('/inrecords','RecordController@inbound')->name('inrecords');
	Route::get('/inrecords/{fdate}/{tdate}/{phone}/{campaign}','RecordController@inbound')->name('inrecords');

	Route::get('/evaluationlists','RecordController@evaluationlists')->name('evaluations');
	Route::get('/evaluationlists/{fdate}/{tdate}/{user}','RecordController@evaluationlists')->name('evaluations');
	Route::get('/evaluation/{type}/{id}/{end_epoch}','RecordController@evaluation')->name('evaluations');
	Route::get('/evaluationexport/{id}','RecordController@evaluationexport')->name('evaluations');
	Route::post('/evaluationrecords/store','RecordController@evaluationstore');

	Route::get('/leads','LeadsController@index')->name('leads');
	Route::get('/leads/{fdate}/{tdate}/{action}/{list}/{status}/{datetype}','LeadsController@index')->name('leads');
	Route::get('/leads/{fdate}/{tdate}/{action}/{list}/{status}/{datetype}/{batchno}','LeadsController@index')->name('leads');
	Route::get('/leadstatus','LeadsController@status')->name('leadstatus');
	Route::get('/leadstatus/{campaign}/{status}','LeadsController@status')->name('leadstatus');
	Route::get('/changestatus/{id}/{status}','LeadsController@changestatus')->name('leadstatus');
	Route::get('/shiftleads','LeadsController@shiftlist')->name('shiftleads');
	Route::get('/shiftleads/{fdate}/{tdate}/{action}/{list}/{shiftlistid}/{status}/{datetype}','LeadsController@shiftlist')->name('shiftleads');
	Route::post('/addnewlist','LeadsController@addnewlist');
	Route::get('/leadoutbounds','LeadsController@outbound')->name('leadoutbounds');
	Route::get('/leadoutbounds/{fdate}/{tdate}','LeadsController@outbound')->name('leadoutbounds');


	Route::get('/autoupload','UploadController@index')->name('uploads');
	Route::post('/autoupload/store','UploadController@store'); 
	Route::get('/autoupload_api','UploadController@indexapi')->name('uploads1');
	Route::post('/autoupload_api/store','UploadController@storeapi');
	Route::get('/agentrecords/{id}','UploadController@agentrecords');

	Route::get('/agent-performance','AgentController@index')->name('performance');
	Route::get('/agent-performance/{fdate}/{tdate}/{campaign}','AgentController@index')->name('performance');
	Route::get('/agent-pause','AgentController@pause')->name('agent-pause');
	Route::get('/agent-pause/{fdate}/{tdate}','AgentController@pause')->name('agent-pause');
	Route::get('/agent-time','AgentController@time')->name('agent-time');
	Route::get('/agent-time/{fdate}/{tdate}/{campaign}','AgentController@time')->name('agent-time');
	Route::get('/agent-logs','AgentController@userlogs')->name('userlogs');
	Route::get('/agent-logs/{fdate}/{tdate}/{user}','AgentController@userlogs')->name('userlogs');
	Route::get('/getagentlogs/{date}/{user}','AgentController@getagentlogs');
	Route::get('/kpi-logs','AgentController@kpilogs')->name('kpilogs');
	Route::get('/kpi-logs/{fdate}/{tdate}/{user}','AgentController@kpilogs')->name('kpilogs');
	Route::get('/getagentkpilogs/{id}','AgentController@getagentkpilogs')->name('kpilogs');
	Route::post('/agentkpilogs/update','AgentController@kpilogsupdate');
	Route::get('/agent-schedule','AgentController@agentschedule')->name('agent-schedule');
	Route::get('/agent-schedule/{fdate}/{tdate}/{user}','AgentController@agentschedule')->name('agent-schedule');
	Route::get('/agentscheduledelete/{id}','AgentController@agentscheduledelete')->name('agentschedule');
	Route::post('/agentschedulestore','AgentController@agentschedulestore');

	Route::get('/master/brands','MasterController@brands')->name('master-brands');
	Route::post('/master/brands/store','MasterController@brandstore');
	Route::get('/master/brands/{id}/delete','MasterController@destroybrand')->name('master-brands');
	Route::get('/master/models','MasterController@models')->name('master-models');
	Route::post('/master/models/store','MasterController@modelstore');
	Route::get('/master/models/{id}/delete','MasterController@destroymodel')->name('master-models');
	Route::get('/master/showroom','MasterController@showroom')->name('master-showroom');
	Route::post('/master/showroom/store','MasterController@showroomstore');
	Route::get('/master/showroom/{id}/delete','MasterController@destroyshowroom')->name('master-showroom');
	Route::get('/master/salesman','MasterController@salesman')->name('master-salesman');
	Route::get('/master/salesman/{id}/delete','MasterController@destroysalesman')->name('master-salesman');
	Route::post('/master/salesman/store','MasterController@salesmanstore');
	Route::get('/master/center','MasterController@center')->name('master-center');
	Route::post('/master/center/store','MasterController@centerstore');
	Route::get('/master/center/{id}/delete','MasterController@destroycenter')->name('master-center');
	Route::get('/master/advisor','MasterController@advisor')->name('master-advisor');
	Route::post('/master/advisor/store','MasterController@advisorstore');
	Route::get('/master/advisor/{id}/delete','MasterController@destroyadvisor')->name('master-advisor');

	Route::get('/upscale','UpscaleController@index')->name('upscale-list');
	Route::get('/upscale/create','UpscaleController@create')->name('upscale-new');
	Route::get('/upscale/{id}','UpscaleController@show')->name('upscale-list');
	Route::post('/upscale/store','UpscaleController@store');
	Route::get('/upscale/{id}/edit','UpscaleController@edit')->name('upscale-list');
	Route::post('/upscale/{id}/update','UpscaleController@update');
	Route::get('/upscale/{id}/delete','UpscaleController@destroy')->name('upscale-list');

	Route::get('/evaluation','EvaluationController@index')->name('evaluation');
	Route::get('/evaluations/{fdate}/{tdate}','EvaluationController@index')->name('evaluation');
	Route::get('/evaluation/show/{id}','EvaluationController@show')->name('evaluation');
	Route::get('/evaluation/insales/{id}','EvaluationController@insales')->name('evaluation');
	Route::get('/evaluation/inservice/{id}','EvaluationController@inservice')->name('evaluation');
	Route::get('/evaluation/outsales/{id}','EvaluationController@outsales')->name('evaluation');
	Route::get('/evaluation/outservice/{id}','EvaluationController@outservice')->name('evaluation');

	Route::post('/evaluation/store','EvaluationController@store');

	Route::post('/getmodel','UpscaleController@getmodel');
	Route::post('/getbrand','UpscaleController@getbrand');



	Route::get('/users','UserController@index');
	Route::get('/users/{id}/delete','UserController@destroy');
	Route::post('/users/store','UserController@store');

	Route::get('/agentinv','InvoiceController@index');
	Route::get('/agentinv/update','InvoiceController@indexinv');
	Route::get('/agentinv/info/{id}','InvoiceController@getinfo');
	Route::post('/agentinv/store','InvoiceController@store');
	Route::post('/agentinv/settings','InvoiceController@settings');

	Route::get('/agent','AgentuserController@index');
    Route::post('/agent/update','AgentuserController@update');
    Route::get('/agent/{id}/delete','AgentuserController@destroy');
    Route::post('/addagent','AgentuserController@store');

	Route::get('/demo1','Demo1Controller@index')->name('demo1');
	Route::get("/agentpause","AgentPauseController@index")->name("agentpause");

	Route::get('/home', 'HomeController@index');

	Route::get('/profile','ProfileController@index');
	Route::post('/profile/update','ProfileController@update');
	Route::get('/user', 'ProfileController@user');
	Route::post('/user/store', 'ProfileController@store');

});

Route::get('/shiftsettingupdate','TimecronController@shiftsettingupdate');
Route::get('/shiftset1','TimecronController@shiftset1');
Route::get('/shiftset2','TimecronController@shiftset2');

Route::auth();








