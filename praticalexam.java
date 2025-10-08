import java.util.*;

class Course {
    private int totalSeats;
    private int registered;

    public Course(int totalSeats) {
        this.totalSeats = totalSeats;
        this.registered = 0;
    }

    public void register() throws Exception {
        if (registered < totalSeats) {
            registered++;
            System.out.println("success");
        } else {
            throw new Exception("failed: no seats available");
        }
    }

    public void drop() throws Exception {
        if (registered > 0) {
            registered--;
            System.out.println("success");
        } else {
            throw new Exception("failed: no registration found");
        }
    }

    public int getAvailableSeats() {
        return totalSeats - registered;
    }
}

public class praticalexam {
    public static void main(String[] args) {
        Scanner sc = new Scanner(System.in);
        int operations = Integer.parseInt(sc.nextLine());

        Course coreCourse = new Course(2);      
        Course electiveCourse = new Course(2);  

        for (int i = 0; i < operations; i++) {
            String[] input = sc.nextLine().split(" ");
            String courseType = input[0];
            String action = input[1];

            try {
                if (courseType.equalsIgnoreCase("core")) {
                    if (action.equalsIgnoreCase("register")) {
                        coreCourse.register();
                    } else if (action.equalsIgnoreCase("drop")) {
                        coreCourse.drop();
                    }
                } else if (courseType.equalsIgnoreCase("elective")) {
                    if (action.equalsIgnoreCase("register")) {
                        electiveCourse.register();
                    } else if (action.equalsIgnoreCase("drop")) {
                        electiveCourse.drop();
                    }
                }
            } catch (Exception e) {
                System.out.println(e.getMessage());
            }
        }

        System.out.println("final seats:");
        System.out.println("Core Course " + coreCourse.getAvailableSeats() + " available");
        System.out.println("Elective Course  " + electiveCourse.getAvailableSeats() + " available");
        System.out.println("24DCE066_Manav_Makwana");
    }
}