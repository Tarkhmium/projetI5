import Community from "@/views/Community.vue";
import CommunityDashboard from "@/views/community/Dashboard.vue";
import CommunityView from "@/views/community/CommunityView.vue";

export default {
  path: "/community",
  component: Community,
  meta: {
    auth: true,
    titles: "titles.community",
  },
  children: [
    {
      path: "",
      component: CommunityDashboard,
      meta: {
        auth: true,
        title: "titles.community",
        data: {
          global: {
            load: {},
          },
          communities: {
            retrieveOne: {
              params: {
                fields: [
                  "id",
                  "name",
                  "long_description",
                  "chat_group_url",
                  "type",
                  "area",
                  "area_google",
                  "center",
                  "center_google",
                  "users_count",
                  [
                    "id",
                    "name",
                    "area",
                    "center",
                    "area_google",
                    "center_google",
                    "users_count",
                    ...[
                      "id",
                      "name",
                      "area",
                      "center",
                      "area_google",
                      "center_google",
                      "users_count",
                    ].map((k) => `children.${k}`),
                  ]
                    .map((k) => `parent.${k}`)
                    .join(","),
                  ["id", "name", "area", "center", "area_google", "center_google", "users_count"]
                    .map((k) => `children.${k}`)
                    .join(","),
                ].join(","),
              },
              id({ user }) {
                if (!user || !user.communities || !user.communities[0]) {
                  return 0;
                }

                return user.communities[0].id;
              },
            },
          },
        },
      },
    },
    {
      path: ":view",
      name: "community-view",
      component: CommunityView,
      props: true,
      meta: {
        auth: true,
        title: "titles.find_vehicle",
        slug: "loanables",
        data: {
          loanables: {
            retrieve: {
              fields:
                "id,type,name,position_google,available,owner.user.id,owner.user.name,owner.user.full_name,owner.user.avatar,image.*",
              per_page: 100,
            },
          },
          loans: {
            loadEmpty: {},
          },
        },
      },
    },
  ],
};
