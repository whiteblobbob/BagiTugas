# BagiTugas

Sistem manajemen proyek berbasis website

## System Roles

- ### Tech Support
  - Mengelola semua akun
  - Memiliki akses penuh

- ### Manager
  - Melakukan evaluasi berdasarkan data-data yang ada
  - Menginput detail proyek dan meng-assign project lead
  - Memberikan tujuan besar dan memantau progress proyek secara keseluruhan
  - Meng-review dan menerima progress proyek
  - Akses penuh

- ### Project Lead
  - Meng-assign anggota-anggota dalam suatu proyek dengan role mereka
  - Memecah tujuan besar menjadi milestones dan memantaunya
  - Membagikan jobdesk anggota dengan menggunakan Responsibility Assignment Matrix
  - Meng-review dan menerima hasil pekerjaan anggota
  - Akses penuh atas proyek yang dipimpin, data lain read-only

- ### User
  - Menjalankan pekerjaan yang sudah diberikan oleh project lead
  - Setiap anggota menulis to-do list mereka pada sebuah milestone. Sebelum diselesaikan, task di-review oleh project lead terlebih dahulu
  - Hanya dapat komentar dan mengubah task di milestone yang dia kerjakan, data lain read-only

## Main Flow
- ### Pembuatan Akun
  - Akun tech support ada sejak sistem berdiri
  - Tech support membuat akun manager
  - Manager/tech support membuat akun-akun project lead dan project member

- ### Input project
  - Manager (dan mungkin project lead) melakukan deal dengan client
  - Manager menginput informasi project, menentukan goal-goal besar, dan meng-assign project lead
  - Project lead meng-assign anggota-anggotanya
  - Project lead membuat milestone dengan menggunakan Responsibility Assignment Matrix (tabel). Setiap role pada proyek memiliki orang (0-1) yang bertugas pada milestone tersebut
  - Anggota menginput list task pada milestone tersebut di rolenya sendiri
  - Anggota melakukan task dan melakukan proses review sebelum menandai task sebagai selesai (via komentar berskala milestone task)

## Tables
ID berbasis UID

- ### User
  - id: string
  - name: string
  - system_role: string (enum 'TECH_SUPPORT', 'MANAGER', 'PROJECT_LEAD', 'USER')
  - All auth related fields will be handled by a library/provider

- ### Role (posisi, bukan system role)
  - id: string
  - name: string (nama role, seperti UI/UX Designer, Backend Engineer, dll.)

- ### RoleUser
  - user_id: string (referensi user, cascading)
  - role_id: string (referensi role, cascading)
  - Tabel pivot many-to-many user dengan role, cascading

- ### Project
  - id: string
  - project_lead_id: string (nullable, referensi user dengan system role project lead, set null saat user dihapus)
  - name: string (nama proyek)
  - description: string
  - client_name: string (nama klien)
  - budget: int (budget proyek)
  - status: string (enum 'PLANNING', 'IN_PROGRESS', 'FINISHED')
  - deadline: date
  - created_at: timestamp

- ### LinkProject
  - id: string
  - project_id: string (referensi project, cascading)
  - link: string

- ### ProjectUser
  - id: string
  - project_id: string (referensi project, cascading)
  - user_id: string (referensi user, cascading)
  - role_id: string (referensi role, posisi user di proyek spesifik tersebut)

- ### Milestone
  - id: string
  - project_id: string (referensi project, cascading)
  - name: string (nama goal)
  - is_finished: boolean

- ### MilestoneComment
  - id: string
  - milestone_id: string (referensi milestone, cascading)
  - user_id: string (referensi user, tidak cascading)
  - text: string
  - created_at: timestamp

- ### MilestoneUser
  - id: string
  - milestone_id: string (referensi milestone, cascading)
  - project_user_id: string (referensi project_user, cascading)
  - role_id: string (referensi role, cascading, composite unique dengan milestone_id untuk aturan 0-1 orang per role)

- ### MilestoneTask
  - id: string
  - milestone_user_id: string (referensi user milestone, cascading)
  - name: string
  - status: string (enum 'TODO', 'IN_PROGRESS', 'IN_REVIEW', 'FINISHED')
  - created_at: timestamp
  - updated_at: timestamp

- ### MilestoneTaskComment
  - id: string
  - milestone_task_id: string (referensi task milestone, cascading)
  - user_id: string (referensi user, tidak cascading)
  - text: string
  - created_at: timestamp

## Notes
- Sistem sepenuhnya dikunci dibalik authentication
- Registrasi publik ditutup

## Out-of-Scope
- Sistem chatting
- Cloud storage