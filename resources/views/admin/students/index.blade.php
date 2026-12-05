@php($roleLabels = ['admin'=>'مدير','staff'=>'موظف','instructor'=>'محاضر','student'=>'طالب'])
<x-layout title="حسابات الطلاب">
    <x-breadcrumbs :items="[['label'=>'حسابات الطلاب']]" />
    <x-page-heading title="حسابات الطلاب" description="مراجعة ملفات الطلاب وحالة حساباتهم وطلبات الالتحاق وتاريخ التسجيل، دون تعديل الحساب أو أدواره." />
    <section class="filter-panel" aria-label="البحث وتصفية حسابات الطلاب"><form class="filters" action="{{ route('admin.students.index') }}" method="get"><div class="field search-field"><label class="field-label" for="q">اسم الطالب أو بريده</label><div class="input-with-icon"><x-icon name="search" :size="18" /><input class="input" name="q" id="q" value="{{ request('q') }}" maxlength="200" placeholder="ابحث بالاسم أو البريد الإلكتروني…"></div></div><div class="field"><label class="field-label" for="status">حالة الحساب</label><select class="input" name="status" id="status"><option value="">جميع الحسابات</option><option value="active" @selected(request('status') === 'active')>نشط</option><option value="inactive" @selected(request('status') === 'inactive')>معطّل</option></select></div><div class="filter-actions"><button class="button" type="submit"><x-icon name="filter" :size="17" />تصفية</button>@if(request()->hasAny(['q','status']))<a class="button button-secondary" href="{{ route('admin.students.index') }}">مسح التصفية</a>@endif</div></form></section>
    @if($students->count())
        <x-data-table title="حسابات تحمل دور طالب" :count="$students->total()" label="حسابات الطلاب المطابقة للبحث، وتشمل الحسابات متعددة الأدوار والمعطلة" class="student-management-table">
            <x-slot:head><tr><th scope="col">الطالب والحساب</th><th scope="col">الحالة والأدوار</th><th scope="col">الطلبات</th><th scope="col">تسجيلات نشطة</th><th scope="col">منسحب منها</th><th scope="col">التفاصيل</th></tr></x-slot:head>
            @foreach($students as $student)<tr><td class="student-account-cell"><a class="table-primary" href="{{ route('admin.students.show', $student) }}">{{ $student->name }}</a><p class="table-secondary"><bdi>{{ $student->email }}</bdi></p>@if($student->studentProfile?->city)<p class="table-secondary">{{ $student->studentProfile->city }}</p>@endif</td><td><x-badge :status="$student->is_active ? 'active' : 'inactive'" /><div class="student-role-list mt-2">@foreach($student->roles as $role)<span class="student-role">{{ $roleLabels[$role->name] ?? $role->name }}</span>@endforeach</div></td><td>{{ $student->applications_count }}</td><td><strong class="dashboard-count">{{ $student->active_enrollments_count }}</strong></td><td>{{ $student->withdrawn_enrollments_count }}</td><td><a class="button button-secondary button-small" href="{{ route('admin.students.show', $student) }}">عرض الملف<x-icon name="chevron-left" :size="14" /></a></td></tr>@endforeach
            <x-slot:pagination>
                {{ $students->links() }}
            </x-slot:pagination>
        </x-data-table>
    @else
        <section class="panel"><x-empty title="لا توجد حسابات طلاب مطابقة" description="غيّر الاسم أو البريد أو حالة الحساب لعرض نتائج أخرى." /></section>
    @endif
</x-layout>
