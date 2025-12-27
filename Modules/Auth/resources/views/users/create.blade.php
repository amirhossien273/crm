<x-layout.default>

    <div class="pt-5 grid grid-cols-12 lg:grid-cols-12">

        <div class="panel">
            <h3 class="text-lg font-bold mb-5">افزودن کاربر جدید</h3>

            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    <div class="flex items-center p-3.5 rounded text-danger bg-danger-light dark:bg-danger-dark-light mb-3">
                        <span class="ltr:pr-2 rtl:pl-2">{{ $error }}</span>
                    </div>
                @endforeach
            @endif

            <form action="{{ route('auth::users.store') }}" method="POST" class="space-y-5">

            @csrf

                <div>
                    <label for="first_name">نام</label>
                    <input name="first_name" id="first_name" type="text" class="form-input" required />
                </div>

                <div>
                    <label for="last_name">نام خانوادگی</label>
                    <input name="last_name" id="last_name" type="text" class="form-input" required />
                </div>

                <div>
                    <label for="mobile">شماره موبایل</label>
                    <input name="mobile" id="mobile" type="number" class="form-input" required />
                </div>

                <div>
                    <label for="password">رمز</label>
                    <input name="password" id="password" type="number" class="form-input" required />
                </div>

                <button type="submit" class="btn btn-primary mt-6">
                    ثبت کاربر
                </button>
            </form>

        </div>

    </div>

</x-layout.default>
