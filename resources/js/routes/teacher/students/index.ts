import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Teacher\Student\ListStudentsController::__invoke
* @see app/Http/Controllers/Teacher/Student/ListStudentsController.php:20
* @route '/teacher/students'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/teacher/students',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Teacher\Student\ListStudentsController::__invoke
* @see app/Http/Controllers/Teacher/Student/ListStudentsController.php:20
* @route '/teacher/students'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Teacher\Student\ListStudentsController::__invoke
* @see app/Http/Controllers/Teacher/Student/ListStudentsController.php:20
* @route '/teacher/students'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Teacher\Student\ListStudentsController::__invoke
* @see app/Http/Controllers/Teacher/Student/ListStudentsController.php:20
* @route '/teacher/students'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Teacher\Student\CreateStudentController::__invoke
* @see app/Http/Controllers/Teacher/Student/CreateStudentController.php:19
* @route '/teacher/students'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/teacher/students',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Teacher\Student\CreateStudentController::__invoke
* @see app/Http/Controllers/Teacher/Student/CreateStudentController.php:19
* @route '/teacher/students'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Teacher\Student\CreateStudentController::__invoke
* @see app/Http/Controllers/Teacher/Student/CreateStudentController.php:19
* @route '/teacher/students'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Teacher\Student\UpdateStudentController::__invoke
* @see app/Http/Controllers/Teacher/Student/UpdateStudentController.php:24
* @route '/teacher/students/{student}'
*/
export const update = (args: { student: number | { id: number } } | [student: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

update.definition = {
    methods: ["patch"],
    url: '/teacher/students/{student}',
} satisfies RouteDefinition<["patch"]>

/**
* @see \App\Http\Controllers\Teacher\Student\UpdateStudentController::__invoke
* @see app/Http/Controllers/Teacher/Student/UpdateStudentController.php:24
* @route '/teacher/students/{student}'
*/
update.url = (args: { student: number | { id: number } } | [student: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { student: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { student: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            student: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        student: typeof args.student === 'object'
        ? args.student.id
        : args.student,
    }

    return update.definition.url
            .replace('{student}', parsedArgs.student.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Teacher\Student\UpdateStudentController::__invoke
* @see app/Http/Controllers/Teacher/Student/UpdateStudentController.php:24
* @route '/teacher/students/{student}'
*/
update.patch = (args: { student: number | { id: number } } | [student: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

const students = {
    index: Object.assign(index, index),
    store: Object.assign(store, store),
    update: Object.assign(update, update),
}

export default students