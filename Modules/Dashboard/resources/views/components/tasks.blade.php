@extends('dashboard::layouts.master')

@section('content')
    <div class="grid lg:grid-cols-2 grid-cols-1 gap-6">

        {{-- Recent Tasks --}}
        <div class="panel h-full w-full">
            <div class="flex items-center justify-between mb-5">
                <h5 class="font-semibold text-lg dark:text-white-light">وظایف من</h5>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                    <tr>
                        <th class="ltr:rounded-l-md rtl:rounded-r-md">نام</th>
                        <th>اختصاص دهنده</th>
                        <th>سررسید</th>
                        <th>وضعیت</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($tasks as $task)
                        <tr class="text-white-dark hover:text-black dark:hover:text-white-light/90 group">
                            <td class="min-w-[150px] text-black dark:text-white">
                                <div class="flex items-center">
                                    <span class="whitespace-nowrap">{{ $task->title->title}}</span>
                                </div>
                            </td>
                            <td class="text-black dark:text-white">
                                {{ optional($task->assignees->first()->assignedBy)->first_name ?? '—' }}
                            </td>
                            <td class="text-black dark:text-white" x-data="{ date: '{{ $task->due_date }}' }">
                                <span x-text="new Date(date).toLocaleDateString('fa-IR')"></span>
                            </td>
                            <td>
                                <span class="badge
                                    {{ match($task->status) {
                                        \Modules\Task\App\Enums\TaskStatus::Pending => 'bg-warning',
                                        \Modules\Task\App\Enums\TaskStatus::InProgress => 'bg-info',
                                        \Modules\Task\App\Enums\TaskStatus::Done,
                                        \Modules\Task\App\Enums\TaskStatus::Finished => 'bg-success',
                                        \Modules\Task\App\Enums\TaskStatus::Canceled => 'bg-danger',
                                    } }}
                                    shadow-md dark:group-hover:bg-transparent">
                                    {{ $task->status->label() }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-black dark:text-white">No tasks assigned</td>
                        </tr>
                    @endforelse

                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
