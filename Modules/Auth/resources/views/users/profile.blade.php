<x-layout.default>

    <div x-data="form">
        <div class="pt-5 grid grid-cols-12 lg:grid-cols-12">

            <div class="panel">

                <div class="mb-5">
                    <form class="space-y-5"
                          method="POST"
                          action="{{ route('auth::users.updateProfile') }}">

                        @csrf

                        <div>
                            <label for="first_name">نام</label>
                            <input id="first_name"
                                   name="first_name"
                                   type="text"
                                   class="form-input"
                                   value="{{ old('first_name', $user->first_name) }}" />
                            @error('first_name')
                            <span class="text-danger text-sm mt-2">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="last_name">نام خانوادگی</label>
                            <input id="last_name"
                                   name="last_name"
                                   type="text"
                                   class="form-input"
                                   value="{{ old('last_name', $user->last_name) }}" />
                            @error('last_name')
                            <span class="text-danger text-sm mt-2">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="mobile">شماره موبایل</label>
                            <input id="mobile"
                                   name="mobile"
                                   type="text"
                                   class="form-input"
                                   value="{{ old('mobile', $user->mobile) }}" />
                            @error('mobile')
                            <span class="text-danger text-sm mt-2">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="password">رمز عبور (در صورت تغییر)</label>
                            <input id="password"
                                   name="password"
                                   type="password"
                                   class="form-input"
                                   placeholder="رمز عبور جدید را وارد کنید" />
                            @error('password')
                            <span class="text-danger text-sm mt-2">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit"
                                class="btn btn-primary !mt-6">
                            بروزرسانی پروفایل
                        </button>

                    </form>
                </div>

            </div>
        </div>
    </div>

</x-layout.default>
