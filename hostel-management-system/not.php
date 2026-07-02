  <!-- RECENT NOTICES -->

        <div class="bg-white p-6 rounded-2xl shadow">

            <h2 class="text-2xl font-bold mb-6">
                Latest Notices
            </h2>

            <?php while ($notice = mysqli_fetch_assoc($noticeQuery)) { ?>

                <div class="border-b pb-4 mb-4">

                    <h3 class="text-xl font-bold mb-2">
                        <?php echo $notice['title']; ?>
                    </h3>

                    <p class="text-gray-600 mb-2">
                        <?php echo $notice['description']; ?>
                    </p>

                    <small class="text-gray-400">
                        <?php echo $notice['created_at']; ?>
                    </small>

                </div>

            <?php } ?>

        </div>