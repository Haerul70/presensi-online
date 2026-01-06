 <div class="appBottomMenu">
     <a href="{{ route('karyawan.dashboard') }}"
         class="item {{ request()->routeIs('karyawan.dashboard') ? 'active' : '' }}">
         <div class="col">
             <ion-icon name="file-tray-full-outline" role="img" class="md hydrated"
                 aria-label="file tray full outline"></ion-icon>
             <strong>Today</strong>
         </div>
     </a>
     <a href="{{ route('presensi.history') }}" class="item {{ request()->routeIs('presensi.history') ? 'active' : '' }}">
         <div class="col">
             <ion-icon name="document-text-outline" role="img" class="md hydrated"
                 aria-label="document text outline"></ion-icon>
             <strong>History</strong>
         </div>
     </a>
     <a href="{{ route('presensi.create-presensi') }}" class="item">
         <div class="col">
             <div class="action-button large">
                 <ion-icon name="camera" role="img" class="md hydrated" aria-label="add outline"></ion-icon>
             </div>
         </div>
     </a>
     <a href="{{ route('presensi.pengajuan-izin') }}"
         class="item {{ request()->routeIs('presensi.pengajuan-izin') ? 'active' : '' }}">
         <div class="col">
             <ion-icon name="calendar-clear-outline" role="img" class="md hydrated"
                 aria-label="calendar clear outline"></ion-icon>
             <strong>Izin</strong>
         </div>
     </a>
     <a href="{{ route('profile.edit-profile') }}"
         class="item {{ request()->routeIs('profile.edit-profile') ? 'active' : '' }}">
         <div class="col">
             <ion-icon name="people-outline" role="img" class="md hydrated" aria-label="people outline"></ion-icon>
             <strong>Profile</strong>
         </div>
     </a>
 </div>
 <!-- * App Bottom Menu -->
