  <!-- The teacher registration form, initially hidden -->
        <form id="teacherForm" class="bg-white p-8 rounded-2xl shadow-lg w-full">
            <h3 class="text-2xl font-semibold text-gray-700 mb-6">Teacher Registration Form</h3>

            <!-- Name Input -->
            <div class="mb-4">
                <label for="teacher_name" class="block text-gray-700 font-medium mb-2">Name</label>
                <input type="text" id="teacher_name" name="teacher_name" placeholder="Enter teacher's name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200">
            </div>

            
            <!-- Email Input -->
            <div class="mb-4">
                <label for="teacher_email" class="block text-gray-700 font-medium mb-2">Email</label>
                <input type="email" id="teacher_email" name="teacher_email" placeholder="Enter teacher's email" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200">
            </div>

            <!-- Password Input -->
            <div class="mb-4">
                <label for="teacher_password" class="block text-gray-700 font-medium mb-2">Password</label>
                <input type="password" id="teacher_password" name="teacher_password" placeholder="Enter  password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200">
            </div>

            <!-- Phone Number Input -->
            <div class="mb-6">
                <label for="teacher_phone" class="block text-gray-700 font-medium mb-2">Phone Number</label>
                <input type="tel" id="teacher_phone" name="teacher_phone" placeholder="Enter phone number" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200">
            </div>


            <!--teacher role -->
            <div class="mb-6">
                <label for="teacher_role" class="block text-gray-700 font-medium mb-2">Role</label>
                <input type="tel" id="teacher_role" name="teacher_role" placeholder="Enter teacher role" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200">
            </div>

            <!-- Submit Button -->
            <div class="flex justify-between items-center">
                <button type="submit" class="bg-green-600 text-white font-semibold py-2 px-6 rounded-lg shadow-md hover:bg-green-700 transition duration-300">
                    Register Teacher
                </button>
                <button type="button" id="closeTeacherFormBtn" class="bg-gray-400 text-white font-semibold py-2 px-6 rounded-lg shadow-md hover:bg-gray-500 transition duration-300">
                    Close
                </button>
            </div>
        </form>