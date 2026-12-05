@php($editing = $announcement->exists)
<x-layout :title="$editing ? 'تعديل إعلان الطلاب' : 'إعلان جديد للطلاب'">
    <x-breadcrumbs :items="[['label'=>'إعلانات الطلاب','url'=>route('admin.student-announcements.index')],['label'=>$editing ? 'تعديل الإعلان' : 'إعلان جديد']]" />
    <x-page-heading :title="$editing ? 'تعديل إعلان الطلاب' : 'إضافة إعلان للطلاب'" description="حدد المحتوى ونطاقًا واحدًا؛ يُتاح الإعلان المنشور لأصحاب التسجيلات النشطة المطابقة فقط." />
    <x-announcement-form :announcement="$announcement" kind="student" :courses="$courses" :groups="$groups" />
</x-layout>
