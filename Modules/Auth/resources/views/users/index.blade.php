<x-layout.default>

    <script src="/assets/js/simple-datatables.js"></script>

    <div x-data="userTable">

        <div class="panel mt-6">
            <div class="flex items-center justify-between">
                <h5 class="font-semibold text-lg">لیست کاربران</h5>
            </div>

            <div class="flex items-center justify-between btn-left">
                <a href="{{ route('auth::users.create') }}"  class="btn btn-primary">
                    ایجاد کاربر جدید
                </a>
            </div>

            <table id="usersTable" class="whitespace-nowrap"></table>
        </div>

        <!-- Delete Modal -->
        <div class="fixed inset-0 bg-[black]/60 z-[999] hidden overflow-y-auto"
             :class="isDeleteModalOpen && '!block'">

            <div class="flex items-center justify-center min-h-screen px-4"
                 @click.self="isDeleteModalOpen = false">

                <div x-show="isDeleteModalOpen"
                     x-transition x-transition.duration.300
                     class="panel border-0 p-0 rounded-lg overflow-hidden w-full max-w-lg my-8">

                    <div class="flex bg-[#fbfbfb] dark:bg-[#121c2c] items-center justify-between px-5 py-3">
                        <h5 class="font-bold text-lg">⚠️ تأیید حذف</h5>
                        <button type="button" class="text-white-dark hover:text-dark"
                                @click="isDeleteModalOpen = false">
                            ✕
                        </button>
                    </div>

                    <div class="p-5">
                        <p class="text-lg">
                            آیا مطمئن هستید که می‌خواهید کاربر
                            <strong class="text-primary" x-text="deletinguserName"></strong>
                            را حذف کنید؟
                        </p>
                        <form :action="`{{ route('auth::users.delete', '') }}/${deletinguserId}`"
                              method="POST" x-ref="deleteForm" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>

                        <div class="flex justify-end items-center mt-8 gap-3">
                            <button type="button" class="btn btn-outline-dark"
                                    @click="isDeleteModalOpen = false">لغو
                            </button>
                            <button type="button" class="btn btn-danger"
                                    @click="$refs.deleteForm.submit()">حذف کن
                            </button>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>

    <style>
        .rtl .dataTable-search {
            margin-right: inherit !important;
        }
        .btn-left{
            left: 35px;
            position: absolute;
        }
    </style>
    <script>
        document.addEventListener('alpine:init', () => {

            Alpine.data('userTable', () => ({

                isDeleteModalOpen: false,
                deletinguserId: null,
                deletinguserName: '',
                toggleUserId: null,
                toggleUserName: '',


                init() {

                    const users = @json($users);   // ← داده‌های محصولات

                    const rows = users.data.map((u) => [
                        u.first_name ?? '-',
                        u.last_name ?? '-',
                        u.mobile ?? '-',
                        u.password ?? '-',
                        '',
                        u.blocked_at ? this.formatDate(u.blocked_at) : '-',
                        '' // عملیات، رندر بعدا در columns.render انجام می‌شود
                    ]);

                    new simpleDatatables.DataTable('#usersTable', {
                        data: {
                            headings: [
                                'نام',
                                'نام خانوادگی',
                                'موبایل',
                                'پسورد',
                                'وضعیت کاربر',
                                'تاریخ غیرفعالسازی',
                                '<div class="text-center">عملیات</div>'
                            ],
                            data: rows
                        },
                        perPage: 10,
                        searchable: true,
                        perPageSelect: [10, 20, 50, 100],
                        labels: {
                            placeholder: 'جستجو...', // متن placeholder جستجو
                            perPage: '{select} رکورد در هر صفحه', // متن انتخاب تعداد رکورد در صفحه
                            noRows: 'هیچ داده‌ای وجود ندارد', // زمانی که داده نیست
                            // info: "نمایش {start} تا {end} از {rows} رکورد", // نمایش اطلاعات
                            info: 'نمایش {end} از {rows} رکورد', // نمایش اطلاعات
                            next: 'بعدی', // دکمه بعدی
                            previous: 'قبلی' // دکمه قبلی
                        },
                        columns: [
                            {
                                select: 4, // ستون وضعیت
                                sortable: false,
                                render: (data, cell, row) => {
                                    const user = users.data[row.dataIndex];
                                    return user.blocked_at
                                        ? `<span class="badge bg-danger">غیرفعال</span>`
                                        : '<span class="badge bg-success">فعال</span>';
                                }
                            },
                            {
                                select: 6, // ستون عملیات
                                sortable: false,
                                render: (data, cell, row) => {
                                    const user = users.data[row.dataIndex];
                                    const checked = !user.blocked_at ? 'checked' : '';
                                    return `
                <div class="flex justify-center items-center gap-2">

                    <a href="/users/${user.id}/edit" class="text-primary" x-tooltip="ویرایش">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" class="w-4.5 h-4.5">
                            <path d="M15.2869 3.15178L14.3601 4.07866L5.83882 12.5999L5.83881 12.5999C5.26166 13.1771 4.97308 13.4656 4.7249 13.7838C4.43213 14.1592 4.18114 14.5653 3.97634 14.995C3.80273 15.3593 3.67368 15.7465 3.41556 16.5208L2.32181 19.8021L2.05445 20.6042C1.92743 20.9852 2.0266 21.4053 2.31063 21.6894C2.59466 21.9734 3.01478 22.0726 3.39584 21.9456L4.19792 21.6782L7.47918 20.5844C8.25353 20.3263 8.6407 20.1973 9.00498 20.0237C9.43469 19.8189 9.84082 19.5679 10.2162 19.2751C10.5344 19.0269 10.8229 18.7383 11.4001 18.1612L19.9213 9.63993L20.8482 8.71306C22.3839 7.17735 22.3839 4.68748 20.8482 3.15178C19.3125 1.61607 16.8226 1.61607 15.2869 3.15178Z" stroke="currentColor" stroke-width="1.5"/>
                            <path opacity="0.5" d="M14.36 4.07812C14.36 4.07812 14.4759 6.04774 16.2138 7.78564C17.9517 9.52354 19.9213 9.6394 19.9213 9.6394M4.19789 21.6777L2.32178 19.8015" stroke="currentColor" stroke-width="1.5"/>
                        </svg>
                    </a>

                    <button type="button"  x-tooltip="حذف" class="text-danger delete-btn"
                        data-id="${user.id}"
                        data-name="${user.first_name ?? ''} ${user.last_name ?? ''}">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" class="w-5 h-5">
                            <path opacity="0.5" d="M9.17065 4C9.58249 2.83481 10.6937 2 11.9999 2C13.3062 2 14.4174 2.83481 14.8292 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            <path d="M20.5001 6H3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            <path d="M18.8334 8.5L18.3735 15.3991C18.1965 18.054 18.108 19.3815 17.243 20.1907C16.378 21 15.0476 21 12.3868 21H11.6134C8.9526 21 7.6222 21 6.75719 20.1907C5.89218 19.3815 5.80368 18.054 5.62669 15.3991L5.16675 8.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            <path opacity="0.5" d="M9.5 11L10 16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            <path opacity="0.5" d="M14.5 11L14 16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </button>
                    <label class="w-12 h-6 relative" x-tooltip="فعال /غیرفعال">
                            <input type="checkbox"
                                   class="custom_switch absolute w-full h-full opacity-0 z-10 cursor-pointer peer"
                                   data-id="${user.id}"
                                   ${checked} />
                            <span class="bg-[#ebedf2] dark:bg-dark block h-full rounded-full
                                         before:absolute before:left-1 before:bg-white dark:before:bg-white-dark
                                         dark:peer-checked:before:bg-white before:bottom-1 before:w-4 before:h-4
                                         before:rounded-full peer-checked:before:left-7 peer-checked:bg-primary
                                         before:transition-all before:duration-300"></span>
                    </label>

                </div>`;
                                }
                            }
                        ], layout: {
                            top: "{search}",
                            bottom: "{info}{select}{pager}",
                        }
                    });


                    // Event delegation برای دکمه‌های delete
                    document.addEventListener('click', (e) => {
                        // دکمه حذف
                        const btn = e.target.closest('.delete-btn');
                        if (btn) {
                            const id = btn.dataset.id;
                            const name = btn.dataset.name;
                            const comp = Alpine.$data(document.querySelector('[x-data="userTable"]'));
                            comp.deleteuser(id, name);
                            return; // فقط برای delete، بقیه رو متوقف می‌کنیم
                        }

                    });

                    document.addEventListener('change', (e) => {
                        const switchEl = e.target.closest('.custom_switch');
                        if (switchEl) {
                            const id = switchEl.dataset.id;
                            const comp = Alpine.$data(document.querySelector('[x-data="userTable"]'));
                            comp.toggleUser(id);  // می‌توانیم toggleUser را کمی تغییر دهیم
                            // ارسال فرم
                            const form = document.createElement('form');
                            form.method = 'POST';
                            form.action = `/users/${id}/toggle-active`;
                            form.innerHTML = '@csrf';
                            document.body.appendChild(form);
                            form.submit();
                        }
                    });


                },

                deleteuser(id, name) {
                    this.deletinguserId = id;
                    this.deletinguserName = name;
                    this.isDeleteModalOpen = true;
                },
                toggleUser(id, name) {
                    this.toggleUserId = id;
                    this.toggleUserName = name;
                },
                formatDate(date) {
                    const dt = new Date(date);
                    return dt.toLocaleDateString("fa-IR");
                },

            }));
        });
    </script>

</x-layout.default>
