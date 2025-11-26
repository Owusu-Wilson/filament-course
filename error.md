# Illuminate\Database\QueryException - Internal Server Error

SQLSTATE[HY000]: General error: 1 no such column: users.user (Connection: sqlite, SQL: select * from "users" where ("users"."user" like %Culpa,%) limit 50)

PHP 8.4.10
Laravel 12.40.1
localhost:8000

## Stack Trace

0 - vendor\laravel\framework\src\Illuminate\Database\Connection.php:824
1 - vendor\laravel\framework\src\Illuminate\Database\Connection.php:778
2 - vendor\laravel\framework\src\Illuminate\Database\Connection.php:397
3 - vendor\laravel\framework\src\Illuminate\Database\Query\Builder.php:3188
4 - vendor\laravel\framework\src\Illuminate\Database\Query\Builder.php:3173
5 - vendor\laravel\framework\src\Illuminate\Database\Query\Builder.php:3763
6 - vendor\laravel\framework\src\Illuminate\Database\Query\Builder.php:3172
7 - vendor\laravel\framework\src\Illuminate\Database\Eloquent\Builder.php:902
8 - vendor\laravel\framework\src\Illuminate\Database\Eloquent\Builder.php:884
9 - vendor\filament\filament\src\Resources\Resource\Concerns\HasGlobalSearch.php:124
10 - vendor\filament\filament\src\GlobalSearch\Providers\DefaultGlobalSearchProvider.php:26
11 - vendor\filament\filament\src\Livewire\GlobalSearch.php:22
12 - vendor\filament\filament\src\Livewire\GlobalSearch.php:36
13 - vendor\laravel\framework\src\Illuminate\Container\BoundMethod.php:36
14 - vendor\laravel\framework\src\Illuminate\Container\Util.php:43
15 - vendor\laravel\framework\src\Illuminate\Container\BoundMethod.php:96
16 - vendor\laravel\framework\src\Illuminate\Container\BoundMethod.php:35
17 - vendor\livewire\livewire\src\Wrapped.php:23
18 - vendor\livewire\livewire\src\Mechanisms\HandleComponents\HandleComponents.php:289
19 - vendor\livewire\livewire\src\Mechanisms\HandleComponents\HandleComponents.php:249
20 - vendor\livewire\livewire\src\Mechanisms\HandleComponents\HandleComponents.php:104
21 - vendor\livewire\livewire\src\LivewireManager.php:102
22 - vendor\livewire\volt\src\LivewireManager.php:35
23 - vendor\livewire\livewire\src\Mechanisms\HandleRequests\HandleRequests.php:94
24 - vendor\laravel\framework\src\Illuminate\Routing\ControllerDispatcher.php:46
25 - vendor\laravel\framework\src\Illuminate\Routing\Route.php:265
26 - vendor\laravel\framework\src\Illuminate\Routing\Route.php:211
27 - vendor\laravel\framework\src\Illuminate\Routing\Router.php:822
28 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:180
29 - vendor\barryvdh\laravel-debugbar\src\Middleware\InjectDebugbar.php:66
30 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
31 - vendor\laravel\framework\src\Illuminate\Routing\Middleware\SubstituteBindings.php:50
32 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
33 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken.php:87
34 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
35 - vendor\laravel\framework\src\Illuminate\View\Middleware\ShareErrorsFromSession.php:48
36 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
37 - vendor\laravel\framework\src\Illuminate\Session\Middleware\StartSession.php:120
38 - vendor\laravel\framework\src\Illuminate\Session\Middleware\StartSession.php:63
39 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
40 - vendor\laravel\framework\src\Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse.php:36
41 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
42 - vendor\laravel\framework\src\Illuminate\Cookie\Middleware\EncryptCookies.php:74
43 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
44 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:137
45 - vendor\laravel\framework\src\Illuminate\Routing\Router.php:821
46 - vendor\laravel\framework\src\Illuminate\Routing\Router.php:800
47 - vendor\laravel\framework\src\Illuminate\Routing\Router.php:764
48 - vendor\laravel\framework\src\Illuminate\Routing\Router.php:753
49 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Kernel.php:200
50 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:180
51 - vendor\livewire\livewire\src\Features\SupportDisablingBackButtonCache\DisableBackButtonCacheMiddleware.php:19
52 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
53 - vendor\barryvdh\laravel-debugbar\src\Middleware\InjectDebugbar.php:66
54 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
55 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull.php:27
56 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
57 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Middleware\TrimStrings.php:47
58 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
59 - vendor\laravel\framework\src\Illuminate\Http\Middleware\ValidatePostSize.php:27
60 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
61 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance.php:109
62 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
63 - vendor\laravel\framework\src\Illuminate\Http\Middleware\HandleCors.php:48
64 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
65 - vendor\laravel\framework\src\Illuminate\Http\Middleware\TrustProxies.php:58
66 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
67 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Middleware\InvokeDeferredCallbacks.php:22
68 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
69 - vendor\laravel\framework\src\Illuminate\Http\Middleware\ValidatePathEncoding.php:26
70 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
71 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:137
72 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Kernel.php:175
73 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Kernel.php:144
74 - vendor\laravel\framework\src\Illuminate\Foundation\Application.php:1220
75 - public\index.php:20
76 - vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php:23

## Request

POST /livewire/update

## Headers

* **host**: localhost:8000
* **connection**: keep-alive
* **content-length**: 477
* **sec-ch-ua-platform**: "Windows"
* **user-agent**: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0
* **sec-ch-ua**: "Chromium";v="142", "Microsoft Edge";v="142", "Not_A Brand";v="99"
* **content-type**: application/json
* **x-livewire**: 
* **sec-ch-ua-mobile**: ?0
* **accept**: */*
* **origin**: http://localhost:8000
* **sec-fetch-site**: same-origin
* **sec-fetch-mode**: cors
* **sec-fetch-dest**: empty
* **referer**: http://localhost:8000/admin/users/create
* **accept-encoding**: gzip, deflate, br, zstd
* **accept-language**: en-US,en;q=0.9
* **cookie**: appearance=dark; XSRF-TOKEN=eyJpdiI6IkxWMm12TXUxQmRJQnB1VGV0OWJRT2c9PSIsInZhbHVlIjoiaXc5djZmNGZIenA0MFpBM29JdHFsVFg4alAzMjhid1JkcjFoR1V4Y3BEVHlZSGsrTWJ3OHFTSGpkcHg2TFF5TWpnUFhpS2lNTzREWHJ1cmwwTy90dkJGQ2ZTUGNpUzNpcm96ME9lWDF2ak9iRFB0ZFRCWjZLOFlPOEhldmcvWWkiLCJtYWMiOiJjZjNmMmJiM2FkZjI4YzVkZWUwYTE4OWE1NzFiOGM3MDk1ODgzOTljMTljN2RkNjZkY2Q1MDI5ZGE3NTdmNDRkIiwidGFnIjoiIn0%3D; laravel-session=eyJpdiI6IjlaVndyVnA2cWZ5VVZuK0xGQmFhVUE9PSIsInZhbHVlIjoiSnZDZFJPUmQ4bVFUWW1LbEZpOUh5ZURNZ25hV1dvOFhVRG4wOTNPYjFmbG1jZytnRFBUUTh0bE4vZzA3WjFobEtGYUw4YUd0a3o0d3o5WjU0RytSanpydDIwTU5KbjJvV3Z0MFlxWWdGTG5GL0JUeXc5K1EwNnNNUFNISnR1eFEiLCJtYWMiOiJjZWE3MWQyYzcyZWUyYWZmZmU5MzMyNmQ5YWViZmIzNDc2ZTE5ZTM5N2EwNDI0NWIyNWNjMzgwNTJhNDY0NDVhIiwidGFnIjoiIn0%3D

## Route Context

controller: Livewire\Mechanisms\HandleRequests\HandleRequests@handleUpdate
route name: livewire.update
middleware: web

## Route Parameters

No route parameter data available.

## Database Queries

* sqlite - select * from "sessions" where "id" = 'mqkcVpCXjkGclfyZpTaN2WUMcDKznotY7D2LeBk2' limit 1 (2.14 ms)
* sqlite - select * from "users" where "id" = 1 limit 1 (0.32 ms)
