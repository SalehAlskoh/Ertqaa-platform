@php($roleLabels = ['admin'=>'مدير','staff'=>'موظف','instructor'=>'محاضر','student'=>'طالب'])
<x-layout :title="'ملف الطالب — '.$student->name">
    <x-breadcrumbs :items="[['label'=>'حسابات الطلاب','url'=>route('admin.students.index')],['label'=>'ملف الطالب']]" />
    <section class="panel group-hero"><div class="group-hero-header"><div class="student-identity-heading"><span class="account-avatar" aria-hidden="true">{{ mb_substr($student->name, 0, 1) }}</span><div><p class="eyebrow">ملف إداري للقراءة</p><h1>{{ $student->name }}</h1><p><bdi>{{ $student->email }}</bdi></p></div></div><x-badge :status="$student->is_active ? 'active' : 'inactive'" /></div></section>
    <div class="detail-layout">
        <div class="student-history-stack">
            <section class="panel"><h2 class="panel-heading"><x-icon name="user" :size="19" />الملف الشخصي</h2><div class="panel-body"><dl class="detail-list student-profile-facts"><div><dt>رقم الهاتف</dt><dd><bdi>{{ $student->studentProfile?->phone_number ?: 'غير مسجل' }}</bdi></dd></div><div><dt>تاريخ الميلاد</dt><dd><x-date :value="$student->studentProfile?->date_of_birth" date-only /></dd></div><div><dt>المستوى التعليمي</dt><dd>{{ $student->studentProfile?->education_level ?: 'غير مسجل' }}</dd></div><div><dt>المؤسسة التعليمية</dt><dd>{{ $student->studentProfile?->institution_name ?: 'غير مسجلة' }}</dd></div><div><dt>المدينة</dt><dd>{{ $student->studentProfile?->city ?: 'غير مسجلة' }}</dd></div><div><dt>تاريخ إنشاء الحساب</dt><dd><x-date :value="$student->created_at" date-only /></dd></div></dl></div></section>
            @if($applications->count())
                <x-data-table title="طلبات الالتحاق" :count="$applications->total()" label="طلبات هذا الطالب بجميع حالاتها، مع روابط المراجعة القائمة">
                    <x-slot:head><tr><th scope="col">الكورس والمجموعة</th><th scope="col">الحالة</th><th scope="col">تاريخ الطلب</th><th scope="col">المراجعة</th></tr></x-slot:head>
                    @foreach($applications as $application)<tr><td><strong class="table-primary">{{ $application->trainingGroup?->course?->title }}</strong><p class="table-secondary"><bdi>{{ $application->trainingGroup?->code }}</bdi> · طلب #{{ $application->id }}</p></td><td><x-application-badge :application="$application" /></td><td><x-date :value="$application->created_at" date-only /></td><td><a class="button button-secondary button-small" href="{{ route('admin.applications.show', $application) }}">تفاصيل الطلب</a></td></tr>@endforeach
                    <x-slot:pagination>
                        {{ $applications->links() }}
                    </x-slot:pagination>
                </x-data-table>
            @else
                <section class="panel"><h2 class="panel-heading">طلبات الالتحاق</h2><x-empty title="لا توجد طلبات لهذا الحساب" description="ستظهر طلبات الطالب هنا بعد التقديم على مجموعة." /></section>
            @endif
            @if($enrollments->count())
                <x-data-table title="تاريخ التسجيلات" :count="$enrollments->total()" label="تسجيلات الطالب النشطة والمنسحب منها محفوظة دون حذف التاريخ">
                    <x-slot:head><tr><th scope="col">الكورس والمجموعة</th><th scope="col">حالة التسجيل</th><th scope="col">تاريخ التأكيد</th><th scope="col">الانسحاب</th><th scope="col">التفاصيل</th></tr></x-slot:head>
                    @foreach($enrollments as $enrollment)<tr><td><strong class="table-primary">{{ $enrollment->application?->trainingGroup?->course?->title }}</strong><p class="table-secondary"><bdi>{{ $enrollment->application?->trainingGroup?->code }}</bdi> · تسجيل #{{ $enrollment->id }}</p></td><td><x-badge :status="$enrollment->status" :label="$enrollment->status === 'active' ? 'تسجيل نشط' : 'منسحب'" /></td><td><x-date :value="$enrollment->enrolled_at" /></td><td>@if($enrollment->withdrawn_at)<x-date :value="$enrollment->withdrawn_at" />@else — @endif</td><td><a class="button button-secondary button-small" href="{{ route('admin.applications.show', $enrollment->application) }}">السجل والتفاصيل</a></td></tr>@endforeach
                    <x-slot:pagination>
                        {{ $enrollments->links() }}
                    </x-slot:pagination>
                </x-data-table>
            @else
                <section class="panel"><h2 class="panel-heading">تاريخ التسجيلات</h2><x-empty title="لا توجد تسجيلات مؤكدة" description="طلبات الالتحاق والحجوزات المبدئية لا تُعد تسجيلات نهائية." /></section>
            @endif
        </div>
        <aside class="detail-side-stack"><section class="panel"><h2 class="panel-heading"><x-icon name="shield" :size="19" />الحساب وصلاحياته</h2><div class="panel-body student-account-summary"><x-badge :status="$student->is_active ? 'active' : 'inactive'" /><div class="student-role-list">@foreach($student->roles as $role)<span class="student-role">{{ $roleLabels[$role->name] ?? $role->name }}</span>@endforeach</div><p class="student-readonly-note">قد يحمل الحساب أكثر من دور. هذه الصفحة للقراءة فقط؛ لا تغيّر الأدوار أو كلمة المرور أو حالة الحساب.</p></div></section><section class="panel"><h2 class="panel-heading">التاريخ محفوظ</h2><div class="panel-body"><p class="student-readonly-note">السجل المنسحب منه يبقى في تاريخ التسجيلات، ولا يُحتسب نشطًا. تفاصيل التحصيل والتأكيد في صفحة الطلب القائمة وفق صلاحيات الإدارة.</p><a class="text-link" href="{{ route('admin.students.index') }}">جميع حسابات الطلاب<x-icon name="arrow-left" :size="15" /></a></div></section></aside>
    </div>
</x-layout>
