import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\AuthController::create
* @see app/Http/Controllers/AuthController.php:15
* @route '/login'
*/
const createb6041c76e8e1cd791f8f89d035d48611 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: createb6041c76e8e1cd791f8f89d035d48611.url(options),
    method: 'get',
})

createb6041c76e8e1cd791f8f89d035d48611.definition = {
    methods: ["get","head"],
    url: '/login',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\AuthController::create
* @see app/Http/Controllers/AuthController.php:15
* @route '/login'
*/
createb6041c76e8e1cd791f8f89d035d48611.url = (options?: RouteQueryOptions) => {
    return createb6041c76e8e1cd791f8f89d035d48611.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AuthController::create
* @see app/Http/Controllers/AuthController.php:15
* @route '/login'
*/
createb6041c76e8e1cd791f8f89d035d48611.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: createb6041c76e8e1cd791f8f89d035d48611.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\AuthController::create
* @see app/Http/Controllers/AuthController.php:15
* @route '/login'
*/
createb6041c76e8e1cd791f8f89d035d48611.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: createb6041c76e8e1cd791f8f89d035d48611.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\AuthController::create
* @see app/Http/Controllers/AuthController.php:15
* @route '/admin/login'
*/
const create047f8ce2fdeb7128b2677a1dd45b96b8 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create047f8ce2fdeb7128b2677a1dd45b96b8.url(options),
    method: 'get',
})

create047f8ce2fdeb7128b2677a1dd45b96b8.definition = {
    methods: ["get","head"],
    url: '/admin/login',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\AuthController::create
* @see app/Http/Controllers/AuthController.php:15
* @route '/admin/login'
*/
create047f8ce2fdeb7128b2677a1dd45b96b8.url = (options?: RouteQueryOptions) => {
    return create047f8ce2fdeb7128b2677a1dd45b96b8.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AuthController::create
* @see app/Http/Controllers/AuthController.php:15
* @route '/admin/login'
*/
create047f8ce2fdeb7128b2677a1dd45b96b8.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create047f8ce2fdeb7128b2677a1dd45b96b8.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\AuthController::create
* @see app/Http/Controllers/AuthController.php:15
* @route '/admin/login'
*/
create047f8ce2fdeb7128b2677a1dd45b96b8.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create047f8ce2fdeb7128b2677a1dd45b96b8.url(options),
    method: 'head',
})

export const create = {
    '/login': createb6041c76e8e1cd791f8f89d035d48611,
    '/admin/login': create047f8ce2fdeb7128b2677a1dd45b96b8,
}

/**
* @see \App\Http\Controllers\AuthController::store
* @see app/Http/Controllers/AuthController.php:20
* @route '/admin/login'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/admin/login',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\AuthController::store
* @see app/Http/Controllers/AuthController.php:20
* @route '/admin/login'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AuthController::store
* @see app/Http/Controllers/AuthController.php:20
* @route '/admin/login'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\AuthController::logout
* @see app/Http/Controllers/AuthController.php:28
* @route '/admin/logout'
*/
export const logout = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: logout.url(options),
    method: 'post',
})

logout.definition = {
    methods: ["post"],
    url: '/admin/logout',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\AuthController::logout
* @see app/Http/Controllers/AuthController.php:28
* @route '/admin/logout'
*/
logout.url = (options?: RouteQueryOptions) => {
    return logout.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AuthController::logout
* @see app/Http/Controllers/AuthController.php:28
* @route '/admin/logout'
*/
logout.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: logout.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\AuthController::dashboard
* @see app/Http/Controllers/AuthController.php:39
* @route '/dashboard'
*/
export const dashboard = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
})

dashboard.definition = {
    methods: ["get","head"],
    url: '/dashboard',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\AuthController::dashboard
* @see app/Http/Controllers/AuthController.php:39
* @route '/dashboard'
*/
dashboard.url = (options?: RouteQueryOptions) => {
    return dashboard.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AuthController::dashboard
* @see app/Http/Controllers/AuthController.php:39
* @route '/dashboard'
*/
dashboard.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\AuthController::dashboard
* @see app/Http/Controllers/AuthController.php:39
* @route '/dashboard'
*/
dashboard.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dashboard.url(options),
    method: 'head',
})

const AuthController = { create, store, logout, dashboard }

export default AuthController