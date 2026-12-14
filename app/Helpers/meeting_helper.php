<?php

if (!function_exists('update_push_notification')) {
    function update_push_notification($meeting_id, $chapter_id, $forum_id) {
        $response = [];
        if (!empty($meeting_id)) {
            $model = new \App\Models\CommonFunctionModel();

            $condition = "chapter_id in (" . $chapter_id . ")";
            if (!empty($forum_id)) {
                $condition .= " and forum_id in (" . $forum_id . ")";
            }
            $new_users = $model->getmultiple_tables_records("user_chapter_forum_transaction", ["user_id"], "", "", "", $condition);

            if (!empty($new_users)) {
                $new_users = array_column($new_users, 'user_id');
            } else {
                $new_users = [];
            }

            $condition = "meeting_id = " . (int)$meeting_id;
            $get_old_chapter_forum = $model->getmultiple_tables_records("chapter_forum_meeting_transaction", ["chapter_id", "forum_id"], "", "", "", $condition);

            $removed_push = [];
            $send_push = [];
            $update = [];

            if (!empty($get_old_chapter_forum)) {
                $chapters = array_column($get_old_chapter_forum, 'chapter_id');
                $forums = array_filter(array_column($get_old_chapter_forum, 'forum_id'));

                $condition = "chapter_id in (" . implode(',', $chapters) . ")";
                if (!empty($forums)) {
                    $condition .= " and forum_id in (" . implode(',', $forums) . ")";
                }
                $old_users = $model->getmultiple_tables_records("user_chapter_forum_transaction", ["user_id"], "", "", "", $condition);
                $old_users = !empty($old_users) ? array_column($old_users, 'user_id') : [];

                $removed_push = array_diff($old_users, $new_users);
                $send_push = array_diff($new_users, $old_users);
                $update = array_intersect($new_users, $old_users);
            }

            $response = [
                "removed_push" => $removed_push,
                "send_push"    => $send_push,
                "update"       => $update
            ];
        }
        return $response;
    }
}
