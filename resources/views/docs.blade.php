@extends('layouts.app')
@section('css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/swagger-ui/3.13.3/swagger-ui.css">
<style type="text/css">
	.doc-section{
		padding: 20px;
	}
.swagger-ui .opblock .opblock-summary-method {
    font-size: 12px;
    padding: 1px 7px;
}
</style>
@endsection

@section('header')
<div class="header" style="padding:20px;">
<h5 style="font-weight: 600;"><i class="fa fa-table"></i> Route documentation </h5>
</div>
@endsection
@section('content')
<section id="routes" class="doc-section swagger-ui">
            <div class="section-block">
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>/</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Maps to the Home route and redirects a user to the dashboard.</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">welcome</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\HomeController@index</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>blacklist</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Show the main view</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">blacklist.index</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\BlacklistController@index</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-post">
                        <div class="opblock-summary opblock-summary-post">
                            <span class="opblock-summary-method">POST</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>blacklist</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Save an entry into the blacklist in database</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">blacklist.store</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\BlacklistController@store</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>blacklist/create</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Show the view to add an entry into the blacklist</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">blacklist.create</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\BlacklistController@create</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-delete">
                        <div class="opblock-summary opblock-summary-delete">
                            <span class="opblock-summary-method">DELETE</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>blacklist/{blacklist}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Delete a blacklist entry in database</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">blacklist.destroy</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\BlacklistController@destroy</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-put">
                        <div class="opblock-summary opblock-summary-put">
                            <span class="opblock-summary-method">PUT|PATCH</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>blacklist/{blacklist}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Update entyry data in database</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">blacklist.update</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\BlacklistController@update</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>blacklist/{blacklist}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">blacklist.show</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\BlacklistController@show</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>blacklist/{blacklist}/edit</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Show the view to edit a blacklist entry</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">blacklist.edit</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\BlacklistController@edit</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-post">
                        <div class="opblock-summary opblock-summary-post">
                            <span class="opblock-summary-method">POST</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>blacklistSearch</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Returns the search results from the blacklist table in the database</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">blacklistSearch</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\BlacklistController@search</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>branch</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Show the main view</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">branch.index</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\BranchController@index</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-post">
                        <div class="opblock-summary opblock-summary-post">
                            <span class="opblock-summary-method">POST</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>branch</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Save a branch in database</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">branch.store</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\BranchController@store</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>branch/create</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Show the view to create a branch</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">branch.create</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\BranchController@create</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-put">
                        <div class="opblock-summary opblock-summary-put">
                            <span class="opblock-summary-method">PUT|PATCH</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>branch/{branch}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Update branch data in database</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">branch.update</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\BranchController@update</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-delete">
                        <div class="opblock-summary opblock-summary-delete">
                            <span class="opblock-summary-method">DELETE</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>branch/{branch}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Delete a branch in database</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">branch.destroy</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\BranchController@destroy</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>branch/{branch}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">branch.show</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\BranchController@show</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>branch/{branch}/edit</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Show the view to edit a branch</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">branch.edit</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\BranchController@edit</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>clearCache</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Route used to run a cache:clear command from the browser on deployment.</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">clearCache</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\UserController@clearCache</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-post">
                        <div class="opblock-summary opblock-summary-post">
                            <span class="opblock-summary-method">POST</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>currency</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Save a currency in database</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">currency.store</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\CurrencyController@store</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>currency</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Show the main view</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">currency.index</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\CurrencyController@index</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>currency/create</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Show the view to create a currency</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">currency.create</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\CurrencyController@create</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-post">
                        <div class="opblock-summary opblock-summary-post">
                            <span class="opblock-summary-method">POST</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>currency/sortable</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Saves the order value of the currency via ajax upon sorting of the currencies table on currency.index</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">sortCurrency</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\CurrencyController@sortable</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-put">
                        <div class="opblock-summary opblock-summary-put">
                            <span class="opblock-summary-method">PUT|PATCH</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>currency/{currency}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Update currency data in database</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">currency.update</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\CurrencyController@update</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-delete">
                        <div class="opblock-summary opblock-summary-delete">
                            <span class="opblock-summary-method">DELETE</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>currency/{currency}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Delete a currency in database</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">currency.destroy</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\CurrencyController@destroy</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>currency/{currency}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">currency.show</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\CurrencyController@show</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>currency/{currency}/edit</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Show the view to edit a currency</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">currency.edit</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\CurrencyController@edit</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>currencyRate/{id}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Get the current currency rate from the database.</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">currencyRate</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\CurrencyController@getRate</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="table-container">
                                        <table class="parameters">
                                            <thead>
                                            <tr>
                                                <th class="col col_header parameters-col_name">Parameter name</th>
                                                <th class="col col_header parameters-col_controller">Description</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">id </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> ID of the currency </div>
                                                        </td>
                                                    </tr>
                                                                                            </tbody>
                                        </table>
                                    </div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>customer</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Generates an excel export of all the customers in the system.</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">customer.index</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\CustomerController@index</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-post">
                        <div class="opblock-summary opblock-summary-post">
                            <span class="opblock-summary-method">POST</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>customer</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Save a customer in the database</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">customer.store</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\CustomerController@store</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>customer/create</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Show the view to create a customer</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">customer.create</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\CustomerController@create</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>customer/excel</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Generates an excel export of all the customers in the system.</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">customerExcelExport</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\CustomerController@indexExcel</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-delete">
                        <div class="opblock-summary opblock-summary-delete">
                            <span class="opblock-summary-method">DELETE</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>customer/{customer}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Delete a customer in database</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">customer.destroy</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\CustomerController@destroy</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>customer/{customer}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">customer.show</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\CustomerController@show</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-put">
                        <div class="opblock-summary opblock-summary-put">
                            <span class="opblock-summary-method">PUT|PATCH</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>customer/{customer}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Update customer data in database</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">customer.update</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\CustomerController@update</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>customer/{customer}/edit</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Show the view to edit a customer</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">customer.edit</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\CustomerController@edit</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>customerPicture/{id}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Returns a page for the upload of a customer picture via ajax</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">customerPicture</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\CustomerController@customerPicture</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="table-container">
                                        <table class="parameters">
                                            <thead>
                                            <tr>
                                                <th class="col col_header parameters-col_name">Parameter name</th>
                                                <th class="col col_header parameters-col_controller">Description</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">id </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> ID of the customer </div>
                                                        </td>
                                                    </tr>
                                                                                            </tbody>
                                        </table>
                                    </div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-post">
                        <div class="opblock-summary opblock-summary-post">
                            <span class="opblock-summary-method">POST</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>customerSearch</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Returns the search results from the customer table in the database</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">customerSearch</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\CustomerController@search</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>exchangeRate</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Show the main view</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">exchangeRate.index</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\ExchangeRateController@index</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-post">
                        <div class="opblock-summary opblock-summary-post">
                            <span class="opblock-summary-method">POST</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>exchangeRate</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Save the exchange rate for a currency in database</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">exchangeRate.store</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\ExchangeRateController@store</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>exchangeRate/create</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">This is a show page that maps to exchangeRate.create that is used to set the current exchange rate for a currency</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">exchangeRate.create</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\ExchangeRateController@create</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="table-container">
                                        <table class="parameters">
                                            <thead>
                                            <tr>
                                                <th class="col col_header parameters-col_name">Parameter name</th>
                                                <th class="col col_header parameters-col_controller">Description</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">id </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> ID of the currency </div>
                                                        </td>
                                                    </tr>
                                                                                            </tbody>
                                        </table>
                                    </div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>exchangeRate/create/{id}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">This is a show page that maps to exchangeRate.create that is used to set the current exchange rate for a currency</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">getExchangeRate</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\ExchangeRateController@create</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="table-container">
                                        <table class="parameters">
                                            <thead>
                                            <tr>
                                                <th class="col col_header parameters-col_name">Parameter name</th>
                                                <th class="col col_header parameters-col_controller">Description</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">id </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> ID of the currency </div>
                                                        </td>
                                                    </tr>
                                                                                            </tbody>
                                        </table>
                                    </div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>exchangeRate/{exchangeRate}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">exchangeRate.show</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\ExchangeRateController@show</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-delete">
                        <div class="opblock-summary opblock-summary-delete">
                            <span class="opblock-summary-method">DELETE</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>exchangeRate/{exchangeRate}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Delete the exchange rate for a currency in database</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">exchangeRate.destroy</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\ExchangeRateController@destroy</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-put">
                        <div class="opblock-summary opblock-summary-put">
                            <span class="opblock-summary-method">PUT|PATCH</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>exchangeRate/{exchangeRate}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Update the exchange rate for a currency in database</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">exchangeRate.update</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\ExchangeRateController@update</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>exchangeRate/{exchangeRate}/edit</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Show the view to edit the exchange rate for a currency</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">exchangeRate.edit</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\ExchangeRateController@edit</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-post">
                        <div class="opblock-summary opblock-summary-post">
                            <span class="opblock-summary-method">POST</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>filterForex</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">filterForex</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\ForexController@filter</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="table-container">
                                        <table class="parameters">
                                            <thead>
                                            <tr>
                                                <th class="col col_header parameters-col_name">Parameter name</th>
                                                <th class="col col_header parameters-col_controller">Description</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">startDate </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> Start date for the date range</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">startTime </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> Start time for the date range</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">endDate </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> End date for the date range</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">endTime </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> End time for the date range</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">branch_id </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> branch_id selected</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">type </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> type of transaction</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">provider </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> provider of transfer service</div>
                                                        </td>
                                                    </tr>
                                                                                            </tbody>
                                        </table>
                                    </div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-post">
                        <div class="opblock-summary opblock-summary-post">
                            <span class="opblock-summary-method">POST</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>filterTransfer</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">filterTransfer</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\TransferController@filter</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="table-container">
                                        <table class="parameters">
                                            <thead>
                                            <tr>
                                                <th class="col col_header parameters-col_name">Parameter name</th>
                                                <th class="col col_header parameters-col_controller">Description</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">startDate </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> Start date for the date range</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">startTime </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> Start time for the date range</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">endDate </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> End date for the date range</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">endTime </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> End time for the date range</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">branch_id </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> branch_id selected</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">type </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> type of transaction</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">provider </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> provider of transfer service</div>
                                                        </td>
                                                    </tr>
                                                                                            </tbody>
                                        </table>
                                    </div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>forex</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">forex.index</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\ForexController@index</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="table-container">
                                        <table class="parameters">
                                            <thead>
                                            <tr>
                                                <th class="col col_header parameters-col_name">Parameter name</th>
                                                <th class="col col_header parameters-col_controller">Description</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">startDate </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> Start date for the date range</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">startTime </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> Start time for the date range</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">endDate </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> End date for the date range</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">endTime </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> End time for the date range</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">branch_id </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> branch_id selected</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">type </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> type of transaction</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">provider </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> provider of transfer service</div>
                                                        </td>
                                                    </tr>
                                                                                            </tbody>
                                        </table>
                                    </div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-post">
                        <div class="opblock-summary opblock-summary-post">
                            <span class="opblock-summary-method">POST</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>forex</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Save a forex transaction in database</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">forex.store</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\ForexController@store</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>forex/create</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">forex.create</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\ForexController@create</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="table-container">
                                        <table class="parameters">
                                            <thead>
                                            <tr>
                                                <th class="col col_header parameters-col_name">Parameter name</th>
                                                <th class="col col_header parameters-col_controller">Description</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">id </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> ID of the customer doing the transfer</div>
                                                        </td>
                                                    </tr>
                                                                                            </tbody>
                                        </table>
                                    </div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>forex/excel/{startDate}/{startTime}/{endDate}/{endTime}/{branch_id}/{type}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">filteredForexExcel</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\ForexController@indexExcel</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="table-container">
                                        <table class="parameters">
                                            <thead>
                                            <tr>
                                                <th class="col col_header parameters-col_name">Parameter name</th>
                                                <th class="col col_header parameters-col_controller">Description</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">startDate </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> Start date for the date range</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">startTime </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> Start time for the date range</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">endDate </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> End date for the date range</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">endTime </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> End time for the date range</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">branch_id </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> branch_id selected</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">type </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> type of transaction</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">provider </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> provider of transfer service</div>
                                                        </td>
                                                    </tr>
                                                                                            </tbody>
                                        </table>
                                    </div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>forex/filtered/{startDate}/{startTime}/{endDate}/{endTime}/{branch_id}/{type}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">filteredForex</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\ForexController@filtered</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="table-container">
                                        <table class="parameters">
                                            <thead>
                                            <tr>
                                                <th class="col col_header parameters-col_name">Parameter name</th>
                                                <th class="col col_header parameters-col_controller">Description</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">startDate </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> Start date for the date range</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">startTime </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> Start time for the date range</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">endDate </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> End date for the date range</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">endTime </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> End time for the date range</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">branch_id </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> branch_id selected</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">type </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> type of transaction</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">provider </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> provider of transfer service</div>
                                                        </td>
                                                    </tr>
                                                                                            </tbody>
                                        </table>
                                    </div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-put">
                        <div class="opblock-summary opblock-summary-put">
                            <span class="opblock-summary-method">PUT|PATCH</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>forex/{forex}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Update forex transaction data in database</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">forex.update</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\ForexController@update</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-delete">
                        <div class="opblock-summary opblock-summary-delete">
                            <span class="opblock-summary-method">DELETE</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>forex/{forex}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Delete a forex transaction in database</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">forex.destroy</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\ForexController@destroy</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>forex/{forex}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">forex.show</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\ForexController@show</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>forex/{forex}/edit</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Show the view to edit a forex transaction</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">forex.edit</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\ForexController@edit</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>forex/{id}/create</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">createForex</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\ForexController@create</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="table-container">
                                        <table class="parameters">
                                            <thead>
                                            <tr>
                                                <th class="col col_header parameters-col_name">Parameter name</th>
                                                <th class="col col_header parameters-col_controller">Description</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">id </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> ID of the customer doing the transfer</div>
                                                        </td>
                                                    </tr>
                                                                                            </tbody>
                                        </table>
                                    </div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>forex/{id}/excel</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Generates an excel export of the forex transaction</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">forexExcelExport</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\ForexController@excel</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="table-container">
                                        <table class="parameters">
                                            <thead>
                                            <tr>
                                                <th class="col col_header parameters-col_name">Parameter name</th>
                                                <th class="col col_header parameters-col_controller">Description</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">id </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> ID of the transfer</div>
                                                        </td>
                                                    </tr>
                                                                                            </tbody>
                                        </table>
                                    </div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>forex/{id}/pdf</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Generates an pdf export of the forex transaction</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">forexPDF</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\ForexController@pdf</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="table-container">
                                        <table class="parameters">
                                            <thead>
                                            <tr>
                                                <th class="col col_header parameters-col_name">Parameter name</th>
                                                <th class="col col_header parameters-col_controller">Description</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">id </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> ID of the transfer</div>
                                                        </td>
                                                    </tr>
                                                                                            </tbody>
                                        </table>
                                    </div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>home</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Maps to the Home route and redirects a user to the dashboard.</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">home</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\HomeController@index</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>idDocument</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Show the main view</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">idDocument.index</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\IDDocumentController@index</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-post">
                        <div class="opblock-summary opblock-summary-post">
                            <span class="opblock-summary-method">POST</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>idDocument</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Save an id document in database</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">idDocument.store</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\IDDocumentController@store</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>idDocument/create</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Show the view to create an id document</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">idDocument.create</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\IDDocumentController@create</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-delete">
                        <div class="opblock-summary opblock-summary-delete">
                            <span class="opblock-summary-method">DELETE</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>idDocument/{idDocument}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Delete an id document in database</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">idDocument.destroy</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\IDDocumentController@destroy</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-put">
                        <div class="opblock-summary opblock-summary-put">
                            <span class="opblock-summary-method">PUT|PATCH</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>idDocument/{idDocument}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Update id document data in database</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">idDocument.update</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\IDDocumentController@update</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>idDocument/{idDocument}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">idDocument.show</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\IDDocumentController@show</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>idDocument/{idDocument}/edit</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Show the view to edit an id document</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">idDocument.edit</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\IDDocumentController@edit</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-post">
                        <div class="opblock-summary opblock-summary-post">
                            <span class="opblock-summary-method">POST</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>image-crop/{id}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Uploads via an ajax call the cropped image for a customer.</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">imageCrop</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\ImageController@imageCropPost</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="table-container">
                                        <table class="parameters">
                                            <thead>
                                            <tr>
                                                <th class="col col_header parameters-col_name">Parameter name</th>
                                                <th class="col col_header parameters-col_controller">Description</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">id </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> ID of customer</div>
                                                        </td>
                                                    </tr>
                                                                                            </tbody>
                                        </table>
                                    </div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-post">
                        <div class="opblock-summary opblock-summary-post">
                            <span class="opblock-summary-method">POST</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>login</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">generated::YKeuCroVw6GIStG2</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\Auth\LoginController@login</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>login</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">login</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\Auth\LoginController@showLoginForm</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-post">
                        <div class="opblock-summary opblock-summary-post">
                            <span class="opblock-summary-method">POST</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>logout</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">logout</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\Auth\LoginController@logout</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>password/confirm</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">password.confirm</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\Auth\ConfirmPasswordController@showConfirmForm</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-post">
                        <div class="opblock-summary opblock-summary-post">
                            <span class="opblock-summary-method">POST</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>password/confirm</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">generated::q49VG4A4lp2OVG2M</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\Auth\ConfirmPasswordController@confirm</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-post">
                        <div class="opblock-summary opblock-summary-post">
                            <span class="opblock-summary-method">POST</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>password/email</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">password.email</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\Auth\ForgotPasswordController@sendResetLinkEmail</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-post">
                        <div class="opblock-summary opblock-summary-post">
                            <span class="opblock-summary-method">POST</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>password/reset</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">password.update</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\Auth\ResetPasswordController@reset</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>password/reset</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">password.request</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\Auth\ForgotPasswordController@showLinkRequestForm</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>password/reset/{token}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">password.reset</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\Auth\ResetPasswordController@showResetForm</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-post">
                        <div class="opblock-summary opblock-summary-post">
                            <span class="opblock-summary-method">POST</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>register</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">generated::UVYkOtQGksGDlaa0</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\Auth\RegisterController@register</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>register</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">register</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\Auth\RegisterController@showRegistrationForm</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>suspicious</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Show the main view</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">suspicious.index</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\SuspiciousController@index</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-post">
                        <div class="opblock-summary opblock-summary-post">
                            <span class="opblock-summary-method">POST</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>suspicious</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">mark a transaction as suspicious</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">suspicious.store</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\SuspiciousController@store</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>suspicious/create</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">suspicious.create</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\SuspiciousController@create</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-put">
                        <div class="opblock-summary opblock-summary-put">
                            <span class="opblock-summary-method">PUT|PATCH</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>suspicious/{suspiciou}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">suspicious.update</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\SuspiciousController@update</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-delete">
                        <div class="opblock-summary opblock-summary-delete">
                            <span class="opblock-summary-method">DELETE</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>suspicious/{suspiciou}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">suspicious.destroy</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\SuspiciousController@destroy</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>suspicious/{suspiciou}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">suspicious.show</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\SuspiciousController@show</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>suspicious/{suspiciou}/edit</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">suspicious.edit</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\SuspiciousController@edit</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>transfer</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">transfer.index</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\TransferController@index</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="table-container">
                                        <table class="parameters">
                                            <thead>
                                            <tr>
                                                <th class="col col_header parameters-col_name">Parameter name</th>
                                                <th class="col col_header parameters-col_controller">Description</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">startDate </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> Start date for the date range</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">startTime </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> Start time for the date range</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">endDate </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> End date for the date range</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">endTime </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> End time for the date range</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">branch_id </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> branch_id selected</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">type </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> type of transaction</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">provider </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> provider of transfer service</div>
                                                        </td>
                                                    </tr>
                                                                                            </tbody>
                                        </table>
                                    </div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-post">
                        <div class="opblock-summary opblock-summary-post">
                            <span class="opblock-summary-method">POST</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>transfer</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Save a money transfer entry in database</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">transfer.store</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\TransferController@store</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>transfer/create</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">transfer.create</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\TransferController@create</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="table-container">
                                        <table class="parameters">
                                            <thead>
                                            <tr>
                                                <th class="col col_header parameters-col_name">Parameter name</th>
                                                <th class="col col_header parameters-col_controller">Description</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">id </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> ID of the customer doing the transfer</div>
                                                        </td>
                                                    </tr>
                                                                                            </tbody>
                                        </table>
                                    </div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>transfer/excel/{startDate}/{startTime}/{endDate}/{endTime}/{branch_id}/{type}/{provider}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">filteredTransferExcel</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\TransferController@indexExcel</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="table-container">
                                        <table class="parameters">
                                            <thead>
                                            <tr>
                                                <th class="col col_header parameters-col_name">Parameter name</th>
                                                <th class="col col_header parameters-col_controller">Description</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">startDate </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> Start date for the date range</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">startTime </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> Start time for the date range</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">endDate </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> End date for the date range</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">endTime </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> End time for the date range</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">branch_id </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> branch_id selected</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">type </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> type of transaction</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">provider </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> provider of transfer service</div>
                                                        </td>
                                                    </tr>
                                                                                            </tbody>
                                        </table>
                                    </div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>transfer/filtered/{startDate}/{startTime}/{endDate}/{endTime}/{branch_id}/{type}/{provider}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">filteredTransfer</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\TransferController@filtered</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="table-container">
                                        <table class="parameters">
                                            <thead>
                                            <tr>
                                                <th class="col col_header parameters-col_name">Parameter name</th>
                                                <th class="col col_header parameters-col_controller">Description</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">startDate </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> Start date for the date range</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">startTime </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> Start time for the date range</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">endDate </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> End date for the date range</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">endTime </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> End time for the date range</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">branch_id </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> branch_id selected</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">type </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> type of transaction</div>
                                                        </td>
                                                    </tr>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">provider </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> provider of transfer service</div>
                                                        </td>
                                                    </tr>
                                                                                            </tbody>
                                        </table>
                                    </div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>transfer/{id}/create</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">createTransfer</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\TransferController@create</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="table-container">
                                        <table class="parameters">
                                            <thead>
                                            <tr>
                                                <th class="col col_header parameters-col_name">Parameter name</th>
                                                <th class="col col_header parameters-col_controller">Description</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">id </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> ID of the customer doing the transfer</div>
                                                        </td>
                                                    </tr>
                                                                                            </tbody>
                                        </table>
                                    </div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>transfer/{id}/excel</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Generates an excel export of the transfer</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">tranferExcelExport</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\TransferController@excel</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="table-container">
                                        <table class="parameters">
                                            <thead>
                                            <tr>
                                                <th class="col col_header parameters-col_name">Parameter name</th>
                                                <th class="col col_header parameters-col_controller">Description</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">id </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> ID of the transfer</div>
                                                        </td>
                                                    </tr>
                                                                                            </tbody>
                                        </table>
                                    </div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>transfer/{id}/pdf</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Generates an pdf export of the transfer</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">transferPDF</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\TransferController@pdf</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="table-container">
                                        <table class="parameters">
                                            <thead>
                                            <tr>
                                                <th class="col col_header parameters-col_name">Parameter name</th>
                                                <th class="col col_header parameters-col_controller">Description</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                                                                    <tr>
                                                        <td class="col parameters-col_name">
                                                            <div class="markdown">id </div>
                                                        </td>
                                                        <td class="col parameters-col_controller">
                                                            <div class="markdown"> ID of the transfer</div>
                                                        </td>
                                                    </tr>
                                                                                            </tbody>
                                        </table>
                                    </div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>transfer/{transfer}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">transfer.show</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\TransferController@show</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-put">
                        <div class="opblock-summary opblock-summary-put">
                            <span class="opblock-summary-method">PUT|PATCH</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>transfer/{transfer}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Update money transfer entry data in database</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">transfer.update</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\TransferController@update</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-delete">
                        <div class="opblock-summary opblock-summary-delete">
                            <span class="opblock-summary-method">DELETE</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>transfer/{transfer}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Delete a money transfer entry in database</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">transfer.destroy</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\TransferController@destroy</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>transfer/{transfer}/edit</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description">Show the view to edit a money transfer entry</div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">transfer.edit</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\TransferController@edit</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-post">
                        <div class="opblock-summary opblock-summary-post">
                            <span class="opblock-summary-method">POST</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>user</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">user.store</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\UserController@store</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>user</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">user.index</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\UserController@index</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>user/create</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">user.create</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\UserController@create</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-put">
                        <div class="opblock-summary opblock-summary-put">
                            <span class="opblock-summary-method">PUT|PATCH</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>user/{user}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">user.update</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\UserController@update</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>user/{user}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">user.show</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\UserController@show</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-delete">
                        <div class="opblock-summary opblock-summary-delete">
                            <span class="opblock-summary-method">DELETE</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>user/{user}</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">user.destroy</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\UserController@destroy</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                                    <div class="opblock opblock-get">
                        <div class="opblock-summary opblock-summary-get">
                            <span class="opblock-summary-method">GET|HEAD</span>
                            <span class="opblock-summary-path">
                                                            <a class="nostyle">
                                                                <span>user/{user}/edit</span>
                                                            </a>
                                                            <img src="data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIGlkPSJMYXllcl8xIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDI0IDI0IiBlbmFibGUtYmFja2dyb3VuZD0ibmV3IDAgMCAyNCAyNCIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+CjxwYXRoIGQ9Ik0xOSA3djRINS44M2wzLjU4LTMuNTlMOCA2bC02IDYgNiA2IDEuNDEtMS40MUw1LjgzIDEzSDIxVjd6Ii8+Cjwvc3ZnPgo=" class="view-line-link">
                                                        </span> <!-- opblock-summary-path -->
                            <div class="opblock-summary-description"></div>
                            <button class="authorization__btn unlocked" aria-label="authorization button unlocked">
                                <svg width="20" height="20">
                                    <use href="#unlocked" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#unlocked"></use>
                                </svg>
                            </button>
                        </div> <!-- opblock-summary -->
                        <div class="opblock-body" style="display: none;"><!-- react-text: 1914 --><!-- /react-text -->
                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Information</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                <div class="table-container">
                                    <table class="parameters">
                                        <thead>
                                        <tr>
                                            <th class="col col_header parameters-col_name">Route name</th>
                                            <th class="col col_header parameters-col_controller">Controller</th>
                                            <th class="col col_header parameters-col_middleware">Middleware</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td class="col parameters-col_name">
                                                <div class="markdown">user.edit</div>
                                            </td>
                                            <td class="col parameters-col_controller">
                                                <div class="markdown"> App\Http\Controllers\UserController@edit</div>
                                            </td>
                                            <td class="col parameters-col_middleware">
                                                <div class="markdown"> web </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-container -->
                            </div> <!-- opblock-section -->

                            <div class="opblock-section">
                                <div class="opblock-section-header">
                                    <div class="tab-header">
                                        <h4 class="opblock-title">Parameters</h4>
                                    </div>
                                </div> <!-- opblock-section-header -->
                                                                    <div class="opblock-description-wrapper"><p>Parameters</p></div>
                                                            </div> <!-- opblock-section -->
                        </div> <!-- opblock-body -->
                    </div> <!-- opblock -->
                            </div> <!-- opblock -->
        </section><!--//doc-section-->
@endsection

@section('scripts')
<script type="text/javascript">
            $(document).ready(function(){
                $(document).on('click', '.opblock-summary', function(){
                    $(this).closest('.opblock').find('.opblock-body').slideToggle("slow");
                });
            });
        </script>
@endsection