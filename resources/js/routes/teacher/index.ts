import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
import students from './students'
import calendar from './calendar'
/**
* @see \App\Http\Controllers\Teacher\ShowDashboardController::__invoke
* @see app/Http/Controllers/Teacher/ShowDashboardController.php:19
* @route '/teacher'
*/
export const dashboard = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
})

dashboard.definition = {
    methods: ["get","head"],
    url: '/teacher',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Teacher\ShowDashboardController::__invoke
* @see app/Http/Controllers/Teacher/ShowDashboardController.php:19
* @route '/teacher'
*/
dashboard.url = (options?: RouteQueryOptions) => {
    return dashboard.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Teacher\ShowDashboardController::__invoke
* @see app/Http/Controllers/Teacher/ShowDashboardController.php:19
* @route '/teacher'
*/
dashboard.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Teacher\ShowDashboardController::__invoke
* @see app/Http/Controllers/Teacher/ShowDashboardController.php:19
* @route '/teacher'
*/
dashboard.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dashboard.url(options),
    method: 'head',
})

const teacher = {
    dashboard: Object.assign(dashboard, dashboard),
    students: Object.assign(students, students),
    calendar: Object.assign(calendar, calendar),
}

export default teacher