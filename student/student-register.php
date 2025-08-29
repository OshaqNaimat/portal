  <!-- The student registration form, initially hidden -->
 
        
        <form id="studentForm" class="bg-white p-8 rounded-2xl shadow-lg w-full" method="POST" action="./register.php">
            <h3 class="text-2xl font-semibold text-gray-700 mb-6">Student Registration Form</h3>

               <!-- Name Input -->
            <div class="mb-4">
                <label for="name" class="block text-gray-700 font-medium mb-2">Name</label>
                <input type="text" id="name" name="name" placeholder="Enter student's name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200">
            </div>

              <!-- class Input -->
            <div class="mb-4">
                <label for="email" class="block text-gray-700 font-medium mb-2">Class</label>
                <input type="text" id="email" name="class" placeholder="Enter student class" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200">
            </div>

             <!-- section Input -->
            <div class="mb-6">
                <label for="phone" class="block text-gray-700 font-medium mb-2">Section</label>
                <input type="text" id="phone" name="Section" placeholder="Enter phone number" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200">
            </div>

                        <!-- Student ID Input -->
            <div class="mb-4">
                <label for="student_id" class="block text-gray-700 font-medium mb-2">Student ID</label>
                <input type="text" id="student_id" name="student_id" placeholder="Enter custom student ID" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200">
            </div>

            <!-- Password Input -->
            <div class="mb-4">
                <label for="password" class="block text-gray-700 font-medium mb-2">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200">
            </div>

          

          
           

            <!-- Submit Button -->
            <div class="flex justify-between items-center">
                <button type="submit" class="bg-green-600 text-white font-semibold py-2 px-6 rounded-lg shadow-md hover:bg-green-700 transition duration-300">
                    Register Student
                </button>
                <button type="button" id="closeStudentFormBtn" class="bg-gray-400 text-white font-semibold py-2 px-6 rounded-lg shadow-md hover:bg-gray-500 transition duration-300">
                    Close
                </button>
            </div>
        </form>